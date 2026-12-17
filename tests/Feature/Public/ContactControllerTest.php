<?php

namespace Tests\Feature\Public;

use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    public function test_guest_can_submit_contact_form(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Kamrul Hasan',
            'email' => 'kamrul@example.com',
            'mobile' => '+8801711000000',
            'subject' => 'membership',
            'message' => 'I would like to know more about joining Primary Education Network.',
            'agree' => '1',
        ]);

        $response->assertRedirect(route('contact') . '#form');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Kamrul Hasan',
            'email' => 'kamrul@example.com',
            'phone' => '+8801711000000',
            'subject' => 'membership',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validates_required_fields_and_consent(): void
    {
        $response = $this->post(route('contact.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message', 'agree']);
    }

    public function test_contact_form_rejects_invalid_subject(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Kamrul Hasan',
            'email' => 'kamrul@example.com',
            'subject' => 'invalid_topic',
            'message' => 'This is a valid message body with enough characters.',
            'agree' => '1',
        ]);

        $response->assertSessionHasErrors(['subject']);
    }
}
