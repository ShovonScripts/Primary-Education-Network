<?php

namespace App\Livewire\Public;

use App\Models\ContactMessage;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('required|email|max:150')]
    public string $email = '';

    #[Validate('nullable|string|max:30')]
    public string $mobile = '';

    #[Validate('required|string|in:membership,training,partnership,volunteer,feedback,other')]
    public string $subject = '';

    #[Validate('required|string|min:10|max:3000')]
    public string $message = '';

    #[Validate('accepted')]
    public bool $agree = false;

    public bool $submitted = false;

    public function submit(): void
    {
        $validated = $this->validate();

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['mobile'] ?: null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $this->reset(['name', 'email', 'mobile', 'subject', 'message', 'agree']);
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.public.contact-form');
    }
}
