<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Enums\EventStatus;
use App\Enums\EventRegistrationStatus;
use Illuminate\Support\Facades\Cache;

class PublicEventService
{
    private const CACHE_TTL = 300;

    public function getUpcomingEvents(int $perPage = 12)
    {
        return Event::published()
            ->upcoming()
            ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)])
            ->with('organizer:id,name')
            ->orderBy('start_date')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getPastEvents(int $perPage = 12)
    {
        return Event::published()
            ->past()
            ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)])
            ->with('organizer:id,name')
            ->orderBy('start_date', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getFeaturedEvents(int $limit = 4)
    {
        return Cache::remember('public_featured_events', self::CACHE_TTL, function () use ($limit) {
            return Event::published()
                ->featured()
                ->upcoming()
                ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)])
                ->with('organizer:id,name')
                ->orderBy('start_date')
                ->limit($limit)
                ->get();
        });
    }

    public function getStats(): array
    {
        return Cache::remember('public_event_stats', self::CACHE_TTL, function () {
            return [
                'totalUpcoming' => Event::published()->upcoming()->count(),
                'totalCompleted' => Event::published()->past()->count(),
                'totalRegistrations' => EventRegistration::where('status', EventRegistrationStatus::Registered)->count(),
            ];
        });
    }
}
