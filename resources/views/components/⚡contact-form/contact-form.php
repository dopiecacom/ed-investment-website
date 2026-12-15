<?php

declare(strict_types=1);

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $message = '';
    public bool $sent = false;

    public function send(): void
    {
        $this->sent = false;

        $validated = $this->validate(
            [
                'name'    => ['required', 'string', 'max:255'],
                'email'   => ['required', 'email', 'max:255'],
                'message' => ['required', 'string', 'max:5000'],
            ],
            [
                'name.required'    => 'Wymagane pole',
                'email.required'   => 'Wymagane pole',
                'email.email'      => 'Nieprawidłowy adres e-mail',
                'message.required' => 'Wymagane pole',
            ],
        );

        $recipient = config('mail.contact_to');

        if (!is_string($recipient) || $recipient === '') {
            $this->addError('message', 'Nie udało się wysłać wiadomości. Spróbuj ponownie później.');

            return;
        }

        Mail::to($recipient)->send(new ContactFormSubmitted(
            name: $validated['name'],
            email: $validated['email'],
            messageBody: $validated['message'],
        ));

        $this->reset(['name', 'email', 'message']);
        $this->sent = true;
    }
};
