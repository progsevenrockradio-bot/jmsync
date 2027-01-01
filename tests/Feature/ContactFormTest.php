<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_renders_with_elche_and_official_email_without_fictitious_phone(): void
    {
        $this->get('/contacto')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Contact')
                ->where('site.footer.address', 'Elche/Alicante')
                ->where('site.footer.email', 'contacto@jmsync.es')
                ->where('site.footer.phone', null)
            );
    }

    public function test_valid_contact_submission_stores_message_and_sends_email(): void
    {
        Mail::fake();
        config(['jmsync.contact.recipient_email' => 'buzon-prueba@example.com']);

        $response = $this->post('/contacto', [
            'name'    => 'Usuario Prueba',
            'email'   => 'usuario@example.com',
            'phone'   => '',
            'subject' => 'Consulta de prueba',
            'message' => 'Este es un mensaje de prueba automatizada suficientemente largo.',
            'website' => '',
        ]);

        $response->assertRedirect('/contacto');
        $response->assertSessionHas('success');
        $response->assertSessionMissing('error');

        $this->assertDatabaseHas('contact_messages', [
            'name'    => 'Usuario Prueba',
            'email'   => 'usuario@example.com',
            'subject' => 'Consulta de prueba',
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            return $mail->hasTo('buzon-prueba@example.com')
                && $mail->hasReplyTo('usuario@example.com', 'Usuario Prueba');
        });

        // Verify admin can view ContactMessage in Filament
        $admin = User::factory()->create(['type' => 'human']);
        $this->actingAs($admin)
            ->get('/admin/contact-messages')
            ->assertOk()
            ->assertSee('Usuario Prueba');
    }

    public function test_contact_validation_rejects_invalid_payload(): void
    {
        Mail::fake();

        $response = $this->from('/contacto')->post('/contacto', [
            'name'    => '',
            'email'   => 'correo-invalido',
            'message' => 'corto',
        ]);

        $response->assertRedirect('/contacto');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_honeypot_blocks_spam_without_saving_or_sending(): void
    {
        Mail::fake();

        $response = $this->post('/contacto', [
            'name'    => 'Spam Bot',
            'email'   => 'bot@example.com',
            'message' => 'Mensaje automático de spam para probar el honeypot.',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertRedirect('/contacto');
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_mail_failure_does_not_show_misleading_success_flash(): void
    {
        config(['jmsync.contact.recipient_email' => 'buzon-prueba@example.com']);

        Mail::shouldReceive('to')
            ->once()
            ->with('buzon-prueba@example.com')
            ->andThrow(new \RuntimeException('SMTP connection refused'));

        $response = $this->post('/contacto', [
            'name'    => 'Usuario Prueba',
            'email'   => 'usuario@example.com',
            'message' => 'Mensaje de prueba cuando falla el servidor SMTP.',
        ]);

        $response->assertRedirect('/contacto');
        $response->assertSessionHas('error');
        $response->assertSessionMissing('success');
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_contact_submission_is_rate_limited(): void
    {
        Mail::fake();
        config(['jmsync.contact.recipient_email' => 'buzon-prueba@example.com']);

        $payload = [
            'name'    => 'Usuario Prueba',
            'email'   => 'usuario@example.com',
            'message' => 'Mensaje de prueba para comprobar el límite de frecuencia.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contacto', $payload)->assertRedirect('/contacto');
        }

        $this->post('/contacto', $payload)->assertStatus(429);
    }
}
