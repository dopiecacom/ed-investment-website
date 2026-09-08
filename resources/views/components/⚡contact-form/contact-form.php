<?php

declare(strict_types=1);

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

        $this->validate(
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

        // Hook up mail/notification delivery later.
        $this->reset(['name', 'email', 'message']);
        $this->sent = true;
    }
};
