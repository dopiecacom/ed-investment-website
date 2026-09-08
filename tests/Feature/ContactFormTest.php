<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_form_requires_fields(): void
    {
        Livewire::test('contact-form')
            ->call('send')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'required',
                'message' => 'required',
            ])
            ->assertSee('Wymagane pole', false);
    }

    public function test_contact_form_validates_email_format(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Jan Kowalski')
            ->set('email', 'niepoprawny')
            ->set('message', 'Treść wiadomości')
            ->call('send')
            ->assertHasErrors(['email' => 'email'])
            ->assertSee('Nieprawidłowy adres e-mail', false);
    }

    public function test_contact_form_can_be_submitted(): void
    {
        Livewire::test('contact-form')
            ->set('name', 'Jan Kowalski')
            ->set('email', 'jan@example.com')
            ->set('message', 'Chciałbym omówić współpracę.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertSet('name', '')
            ->assertSet('email', '')
            ->assertSet('message', '')
            ->assertSee('Dziękujemy', false);
    }
}
