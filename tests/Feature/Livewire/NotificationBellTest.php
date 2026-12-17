<?php

namespace Tests\Feature\Livewire;

use App\Livewire\NotificationBell;
use App\Notifications\TestNotification;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationBellTest extends TestCase
{
    public function test_notification_bell_marks_single_and_all_as_read(): void
    {
        $member = $this->loginAsMember();

        $n1 = $member->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => TestNotification::class,
            'data' => ['title' => 'First Notice'],
        ]);
        $member->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => TestNotification::class,
            'data' => ['title' => 'Second Notice'],
        ]);

        Livewire::test(NotificationBell::class)
            ->assertSee('2')
            ->call('markAsRead', $n1->id)
            ->assertSee('1')
            ->call('markAllAsRead');

        $this->assertEquals(0, $member->fresh()->unreadNotifications()->count());
    }
}
