<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        $page = null;
        try {
            $page = Page::published()->where('slug', 'contacto')->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        return Inertia::render('Contact', [
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: 'Hablemos de tu proyecto',
                'hero_subtitle' => $page?->hero_subtitle ?: 'Cuéntame qué necesitas resolver y cómo trabajas actualmente. Revisaré tu consulta para definir el alcance y proponerte una solución adecuada.',
            ],
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        // Honeypot check (spam protection)
        if ($request->filled(config('jmsync.contact.honeypot_field', 'website'))) {
            return redirect()->route('contact')->with('success', 'Mensaje enviado correctamente.');
        }

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email:rfc', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required'    => 'Por favor, indica tu nombre.',
            'email.required'   => 'Por favor, indica tu correo electrónico.',
            'email.email'      => 'El correo electrónico no tiene un formato válido.',
            'message.required' => 'Por favor, escribe tu mensaje.',
            'message.min'      => 'El mensaje debe tener al menos :min caracteres.',
        ]);

        $contactMessage = ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
        ]);

        $recipient = trim((string) config('jmsync.contact.recipient_email', ''));

        if ($recipient === '') {
            Log::error('Contact notification recipient is not configured.', [
                'contact_message_id' => $contactMessage->id,
            ]);

            return redirect()->route('contact')
                ->withInput()
                ->with('error', 'No pudimos completar el envío por correo en este momento. Por favor, escríbenos directamente a contacto@jmsync.es.');
        }

        try {
            Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Failed to send contact notification email.', [
                'contact_message_id' => $contactMessage->id,
                'error'              => $e->getMessage(),
            ]);

            return redirect()->route('contact')
                ->withInput()
                ->with('error', 'No pudimos enviar tu mensaje por correo en este momento. Por favor, inténtalo de nuevo más tarde o escríbenos a contacto@jmsync.es.');
        }

        return redirect()->route('contact')
            ->with('success', '¡Mensaje enviado! Nos pondremos en contacto contigo pronto.');
    }
}
