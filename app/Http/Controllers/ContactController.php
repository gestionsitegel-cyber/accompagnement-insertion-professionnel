<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use App\Rules\BeninPhoneNumber;

class ContactController extends Controller
{
    /**
     * Traiter le formulaire de contact.
     */
    public function send(Request $request): RedirectResponse
    {
        // 1. Validation des informations
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => [
                'required',
                new BeninPhoneNumber(),
            ],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'Veuillez renseigner votre nom.',
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            // 'phone.max' => 'Le numéro de téléphone est trop long.',
            'subject.required' => 'Veuillez sélectionner un sujet.',
            'message.required' => 'Veuillez écrire votre message.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            'message.max' => 'Votre message ne doit pas dépasser 5 000 caractères.',
        ]);

        // 2. Vérifier l'adresse de réception
        $recipient = config('contact.recipient');

        if (empty($recipient)) {
            Log::error('Adresse de réception du formulaire de contact non configurée.');

            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Le service de contact est momentanément indisponible. Veuillez réessayer plus tard.',
                ]);
        }

        // 3. Envoyer la demande par e-mail
        try {
            Mail::to($recipient)->send(
                new ContactMessageMail($validated)
            );

            return back()->with(
                'success',
                'Votre message a bien été envoyé. Notre équipe vous remercie et vous répondra dans les meilleurs délais.'
            );

        } catch (\Throwable $exception) {
            Log::error('Erreur lors de l’envoi du formulaire de contact.', [
                'email' => $validated['email'],
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'contact' => 'Une erreur est survenue lors de l’envoi de votre message. Veuillez réessayer ultérieurement.',
                ]);
        }
    }
}
