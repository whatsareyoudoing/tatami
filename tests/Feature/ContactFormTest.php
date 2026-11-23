<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_is_emailed_to_the_shop_with_reply_to_the_sender(): void
    {
        Mail::fake();
        config(['shop.order_notify_email' => 'toko@example.com']);

        $this->from('/custom-tatami')
            ->post('/kontak', ['nama' => 'Budi', 'email' => 'budi@example.com', 'pesan' => 'Ukuran 3x3 berapa?'])
            ->assertRedirect(url('/custom-tatami') . '#kontak')
            ->assertSessionHas('success');

        Mail::assertSent(ContactMessageMail::class, fn (ContactMessageMail $mail) => $mail->hasTo('toko@example.com')
            && $mail->hasReplyTo('budi@example.com')
            && $mail->pesan === 'Ukuran 3x3 berapa?');
    }

    public function test_bot_filling_the_hidden_field_sends_nothing(): void
    {
        Mail::fake();
        config(['shop.order_notify_email' => 'toko@example.com']);

        $this->from('/kontak')
            ->post('/kontak', ['nama' => 'Bot', 'email' => 'bot@example.com', 'pesan' => 'spam', 'website' => 'http://spam.test'])
            ->assertSessionHasErrors('website');

        Mail::assertNothingSent();
    }

    public function test_pages_with_the_form_render(): void
    {
        $this->get('/custom-tatami')->assertOk()->assertSee('Konsultasi atau Tanya Lebih Lanjut')->assertSee(route('contact.send'));
        $this->get('/kontak')->assertOk()->assertSee(route('contact.send'));
    }
}
