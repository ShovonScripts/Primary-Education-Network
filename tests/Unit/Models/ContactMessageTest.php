<?php

namespace Tests\Unit\Models;

use App\Models\ContactMessage;
use Carbon\Carbon;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $msg = ContactMessage::factory()->create();
        $this->assertInstanceOf(ContactMessage::class, $msg);
    }

    public function test_is_read_cast_returns_boolean(): void
    {
        $msg = ContactMessage::factory()->create(['is_read' => true]);
        $this->assertTrue($msg->is_read);
        $this->assertIsBool($msg->is_read);
    }

    public function test_read_at_cast_returns_carbon_instance(): void
    {
        $msg = ContactMessage::factory()->create(['read_at' => now()]);
        $this->assertNotNull($msg->read_at);
        $this->assertInstanceOf(Carbon::class, $msg->read_at);
    }

    public function test_scope_unread_returns_only_unread_messages(): void
    {
        ContactMessage::factory()->create(['is_read' => false]);
        ContactMessage::factory()->create(['is_read' => true]);

        $unread = ContactMessage::unread()->get();
        $this->assertCount(1, $unread);
        $this->assertTrue($unread->first()->is_read === false);
    }

    public function test_scope_read_returns_only_read_messages(): void
    {
        ContactMessage::factory()->create(['is_read' => false]);
        ContactMessage::factory()->create(['is_read' => true]);

        $read = ContactMessage::read()->get();
        $this->assertCount(1, $read);
        $this->assertTrue($read->first()->is_read === true);
    }

    public function test_mark_as_read_updates_fields(): void
    {
        $msg = ContactMessage::factory()->create(['is_read' => false, 'read_at' => null]);
        $msg->markAsRead();

        $this->assertTrue($msg->fresh()->is_read);
        $this->assertNotNull($msg->fresh()->read_at);
    }
}
