<?php

namespace Tests\Feature;

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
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
        config(['mail.contact_to' => 'sekretariat@ed-investment.pl']);

        Mail::fake();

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

        Mail::assertSent(ContactFormSubmitted::class, function (ContactFormSubmitted $mail): bool {
            return $mail->hasTo('sekretariat@ed-investment.pl')
                && $mail->name === 'Jan Kowalski'
                && $mail->email === 'jan@example.com'
                && $mail->messageBody === 'Chciałbym omówić współpracę.';
        });

        Mail::assertNothingQueued();
    }
}
