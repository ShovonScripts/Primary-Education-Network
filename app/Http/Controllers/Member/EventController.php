<?php

namespace App\Http\Controllers\Member;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Event\RegisterEventRequest;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function __construct(
        protected EventService $eventService,
    ) {}

    public function index()
    {
        $events = Event::where('user_id', auth()->id())
            ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $registrations = auth()->user()->eventRegistrations()
            ->with('event')
            ->where('status', EventRegistrationStatus::Registered)
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'registrations');

        return view('member.events.index', compact('events', 'registrations'));
    }

    public function create()
    {
        return view('member.events.create');
    }

    public function store(StoreEventRequest $request)
    {
        $event = $this->eventService->createDraft(
            $request->user(),
            $request->validated()
        );

        return redirect()->route('member.events.edit', $event)
            ->with('success', __('Event has been created!'))
            ->with('flash', [
                'type' => 'success',
                'message' => __('Event created! Admin approval required for publication.'),
            ]);
    }

    public function edit(Event $event)
    {
        Gate::authorize('update', $event);

        return view('member.events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        Gate::authorize('update', $event);

        $this->eventService->updateDraft($event, $request->validated());

        return redirect()->route('member.events.edit', $event)
            ->with('success', __('Event has been updated!'));
    }

    public function register(RegisterEventRequest $request, Event $event)
    {
        Gate::authorize('register', $event);

        try {
            $this->eventService->registerParticipant($event, $request->user());
        } catch (\RuntimeException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => __('You are registered for the event!')]);
        }

        return redirect()->route('events.show', $event)
            ->with('success', __('You are registered for the event!'));
    }

    public function unregister(Request $request, Event $event)
    {
        try {
            $this->eventService->unregisterParticipant($event, $request->user());
        } catch (\RuntimeException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Registration has been cancelled!')]);
        }

        return redirect()->route('events.show', $event)
            ->with('success', __('Registration has been cancelled!'));
    }
}
