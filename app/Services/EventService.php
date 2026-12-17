<?php

namespace App\Services;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Events\EventCancelled;
use App\Events\EventCreated;
use App\Events\EventParticipantRegistered;
use App\Events\EventParticipantUnregistered;
use App\Events\EventPublished;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventService
{
    public function createDraft(User $user, array $data): Event
    {
        $data['user_id'] = $user->id;
        $data['status'] = EventStatus::Draft;

        if (isset($data['banner']) && $data['banner'] instanceof UploadedFile) {
            $data['banner'] = $data['banner']->store('events/banners', 'public');
        }

        $event = new Event($data);
        $event->slug = Str::slug($event->title).'-'.Str::random(6);
        $event->save();

        event(new EventCreated($event, $user));

        return $event;
    }

    public function updateDraft(Event $event, array $data): Event
    {
        if (isset($data['banner']) && $data['banner'] instanceof UploadedFile) {
            if ($event->banner) {
                Storage::disk('public')->delete($event->banner);
            }
            $data['banner'] = $data['banner']->store('events/banners', 'public');
        }

        $event->update($data);

        return $event->fresh();
    }

    public function publish(Event $event, User $editor): Event
    {
        if ($event->status !== EventStatus::Draft) {
            throw new \RuntimeException(__('Only draft events can be published.'));
        }

        $event->update(['status' => EventStatus::Published]);
        event(new EventPublished($event, $editor));

        return $event->fresh();
    }

    public function cancel(Event $event, User $editor, string $reason): Event
    {
        if ($event->status === EventStatus::Cancelled) {
            throw new \RuntimeException(__('Event has already been cancelled.'));
        }

        $event->update(['status' => EventStatus::Cancelled]);
        event(new EventCancelled($event, $editor, $reason));

        return $event->fresh();
    }

    public function toggleFeature(Event $event): Event
    {
        $event->update(['is_featured' => ! $event->is_featured]);

        return $event->fresh();
    }

    public function registerParticipant(Event $event, User $user): void
    {
        if ($event->status !== EventStatus::Published) {
            throw new \RuntimeException(__('Registration is only available for published events.'));
        }

        if ($event->registration_deadline && $event->registration_deadline->isPast()) {
            throw new \RuntimeException(__('Registration period has ended.'));
        }

        if ($event->capacity && $event->current_participants >= $event->capacity) {
            throw new \RuntimeException(__('Event is full.'));
        }

        if ($event->registrations()->where('user_id', $user->id)->whereIn('status', [EventRegistrationStatus::Registered, EventRegistrationStatus::Attended])->exists()) {
            throw new \RuntimeException(__('You are already registered for this event.'));
        }

        DB::transaction(function () use ($event, $user) {
            $event->registrations()->create([
                'user_id' => $user->id,
                'status' => EventRegistrationStatus::Registered,
                'registered_at' => now(),
            ]);

            $event->increment('current_participants');

            event(new EventParticipantRegistered($event, $user));
        });
    }

    public function unregisterParticipant(Event $event, User $user): void
    {
        $registration = $event->registrations()
            ->where('user_id', $user->id)
            ->where('status', EventRegistrationStatus::Registered)
            ->first();

        if (! $registration) {
            throw new \RuntimeException(__('You are not registered for this event.'));
        }

        DB::transaction(function () use ($event, $registration, $user) {
            $registration->update(['status' => EventRegistrationStatus::Cancelled]);

            $event->decrement('current_participants');

            event(new EventParticipantUnregistered($event, $user));
        });
    }

    public function markAttended(Event $event, User $user): void
    {
        $registration = $event->registrations()
            ->where('user_id', $user->id)
            ->where('status', EventRegistrationStatus::Registered)
            ->firstOrFail();

        $registration->update([
            'status' => EventRegistrationStatus::Attended,
            'attended_at' => now(),
        ]);
    }
}
