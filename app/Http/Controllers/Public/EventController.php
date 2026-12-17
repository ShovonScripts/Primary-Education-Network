<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\PublicEventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(
        protected PublicEventService $eventService,
    ) {}

    public function index(Request $request)
    {
        $tab = $request->get('tab', 'upcoming');

        $events = match ($tab) {
            'past' => $this->eventService->getPastEvents(),
            default => $this->eventService->getUpcomingEvents(),
        };

        $featured = $this->eventService->getFeaturedEvents();
        $stats = $this->eventService->getStats();

        if ($request->wantsJson()) {
            return response()->json(compact('events', 'featured', 'stats', 'tab'));
        }

        return view('public.events.index', compact('events', 'featured', 'stats', 'tab'));
    }

    public function show(Event $event)
    {
        abort_unless($event->status === EventStatus::Published, 404);

        $event->loadCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)]);
        $event->load('organizer:id,name');

        if (request()->wantsJson()) {
            return response()->json(compact('event'));
        }

        return view('public.events.show', compact('event'));
    }
}
