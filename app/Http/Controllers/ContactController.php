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
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';

        $page = null;
        try {
            $page = Page::published()->locale($locale)
                ->where(fn ($q) => $q->where('translation_group', 'contact')
                    ->orWhere('slug', $isEn ? 'contact' : 'contacto'))
                ->first();
        } catch (\Throwable) {
            // Table may not exist before migrations
        }

        return Inertia::render('Contact', [
            'pageContent' => [
                'hero_title'    => $page?->hero_title ?: ($isEn ? "Let's talk about your project" : 'Hablemos de tu proyecto'),
                'hero_subtitle' => $page?->hero_subtitle ?: ($isEn
                    ? 'Tell me what you need to solve and how you currently work. I will review your enquiry to define the scope and propose a suitable solution.'
                    : 'Cuéntame qué necesitas resolver y cómo trabajas actualmente. Revisaré tu consulta para definir el alcance y proponerte una solución adecuada.'),
            ],
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $isEn = $locale === 'en';
        $contactRoute = $isEn ? 'en.contact' : 'contact';

        // Honeypot check (spam protection)
        if ($request->filled(config('jmsync.contact.honeypot_field', 'website'))) {
            return redirect()->route($contactRoute)->with(
                'success',
                $isEn ? 'Message sent successfully.' : 'Mensaje enviado correctamente.'
            );
        }

        $messages = $isEn
            ? [
                'name.required'    => 'Please enter your name.',
                'email.required'   => 'Please enter your email address.',
                'email.email'      => 'Please enter a valid email address.',
                'message.required' => 'Please write your message.',
                'message.min'      => 'The message must be at least :min characters.',
            ]
            : [
                'name.required'    => 'Por favor, indica tu nombre.',
                'email.required'   => 'Por favor, indica tu correo electrónico.',
                'email.email'      => 'El correo electrónico no tiene un formato válido.',
                'message.required' => 'Por favor, escribe tu mensaje.',
                'message.min'      => 'El mensaje debe tener al menos :min caracteres.',
            ];

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email:rfc', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], $messages);

        $contactMessage = ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
        ]);

        $recipient = trim((string) config('jmsync.contact.recipient_email', ''));

        if ($recipient === '') {
            Log::error('Contact notification recipient is not configured.', [
                'contact_message_id' => $contactMessage->id,
            ]);

            return redirect()->route($contactRoute)
                ->withInput()
                ->with('error', $isEn
                    ? 'We could not send your message by email right now. Please write directly to contacto@jmsync.es.'
                    : 'No pudimos completar el envío por correo en este momento. Por favor, escríbenos directamente a contacto@jmsync.es.');
        }

        try {
            Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Failed to send contact notification email.', [
                'contact_message_id' => $contactMessage->id,
                'error'              => $e->getMessage(),
            ]);

            return redirect()->route($contactRoute)
                ->withInput()
                ->with('error', $isEn
                    ? 'We could not send your message by email right now. Please try again later or write to contacto@jmsync.es.'
                    : 'No pudimos enviar tu mensaje por correo en este momento. Por favor, inténtalo de nuevo más tarde o escríbenos a contacto@jmsync.es.');
        }

        return redirect()->route($contactRoute)
            ->with('success', $isEn
                ? 'Message sent! We will get back to you soon.'
                : '¡Mensaje enviado! Nos pondremos en contacto contigo pronto.');
    }
}
