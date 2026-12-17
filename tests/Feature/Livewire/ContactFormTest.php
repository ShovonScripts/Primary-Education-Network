<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Public\ContactForm;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_form_submits_and_saves_message(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Nadia Islam')
            ->set('email', 'nadia@example.com')
            ->set('mobile', '+8801711000111')
            ->set('subject', 'partnership')
            ->set('message', 'We would like to partner with PEN for teacher training.')
            ->set('agree', true)
            ->call('submit')
            ->assertSet('submitted', true)
            ->assertSet('name', '')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Nadia Islam',
            'email' => 'nadia@example.com',
            'phone' => '+8801711000111',
            'subject' => 'partnership',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'subject', 'message', 'agree']);
    }
}
