<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function __construct(
        protected EventService $eventService,
    ) {}

    public function index(Request $request)
    {
        $query = Event::with('organizer:id,name')
            ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $sortField = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $events = $query->orderBy($sortField, $sortDir)->paginate(15)->withQueryString();

        $stats = [
            'total' => Event::count(),
            'published' => Event::where('status', EventStatus::Published)->count(),
            'upcoming' => Event::where('start_date', '>', now())->count(),
            'draft' => Event::where('status', EventStatus::Draft)->count(),
        ];

        return view('admin.events.index', compact('events', 'stats'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();
        $data['allow_registration'] = $request->boolean('allow_registration');
        $event = $this->eventService->createDraft($request->user(), $data);

        return redirect()->route('admin.events.review', $event)
            ->with('success', __('Event created successfully.'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $data = $request->validated();
        $data['allow_registration'] = $request->boolean('allow_registration');
        $this->eventService->updateDraft($event, $data);

        return redirect()->route('admin.events.review', $event)
            ->with('success', __('Event updated successfully.'));
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
        ]);

        $path = $request->file('file')->store('events/content', 'public');

        return response()->json([
            'location' => Storage::url($path),
        ]);
    }

    public function review(Event $event)
    {
        $event->load([
            'organizer:id,name,email,mobile,designation',
            'registrations' => fn ($q) => $q->with('user:id,name,email')->orderBy('registered_at'),
        ]);

        return view('admin.events.review', compact('event'));
    }

    public function publish(Request $request, Event $event)
    {
        Gate::authorize('publish', $event);

        try {
            $this->eventService->publish($event, $request->user());
        } catch (\RuntimeException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Event has been published!')]);
        }

        return redirect()->route('admin.events.review', $event)
            ->with('success', __('Event has been published!'));
    }

    public function cancel(Request $request, Event $event)
    {
        Gate::authorize('cancel', $event);

        $request->validate(['reason' => 'required|string|max:1000']);

        try {
            $this->eventService->cancel($event, $request->user(), $request->reason);
        } catch (\RuntimeException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Event has been cancelled!')]);
        }

        return redirect()->route('admin.events.review', $event)
            ->with('success', __('Event has been cancelled!'));
    }

    public function toggleFeature(Request $request, Event $event)
    {
        Gate::authorize('toggleFeature', $event);

        $event = $this->eventService->toggleFeature($event);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $event->is_featured ? __('Event has been featured!') : __('Event has been unfeatured!'),
                'is_featured' => $event->is_featured,
            ]);
        }

        return back()->with('success', $event->is_featured ? __('Event has been featured!') : __('Event has been unfeatured!'));
    }

    public function participants(Event $event)
    {
        $event->load([
            'registrations' => fn ($q) => $q->with('user:id,name,email,mobile,designation')->orderBy('registered_at'),
        ]);

        $stats = [
            'total' => $event->registrations->count(),
            'registered' => $event->registrations->where('status', EventRegistrationStatus::Registered)->count(),
            'attended' => $event->registrations->where('status', EventRegistrationStatus::Attended)->count(),
            'cancelled' => $event->registrations->where('status', EventRegistrationStatus::Cancelled)->count(),
        ];

        return view('admin.events.participants', compact('event', 'stats'));
    }

    public function exportParticipants(Event $event)
    {
        $registrations = $event->registrations()
            ->with('user:id,name,email,mobile,designation,division_id,district_id')
            ->orderBy('registered_at')
            ->get();

        $csv = "Name,Email,Mobile,Designation,Status,Registered At,Attended At\n";

        foreach ($registrations as $reg) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                $reg->user->name,
                $reg->user->email,
                $reg->user->mobile ?? '',
                $reg->user->designation?->label() ?? '',
                $reg->status->label(),
                $reg->registered_at?->format('Y-m-d H:i') ?? '',
                $reg->attended_at?->format('Y-m-d H:i') ?? '',
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="participants-'.$event->slug.'.csv"',
        ]);
    }
}
