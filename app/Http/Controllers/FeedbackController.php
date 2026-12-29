<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Feedback;
use App\Models\Journey;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Affiche le formulaire de commentaire.
     *
     * Le parcours peut être transmis dans l'URL.
     * À défaut, on utilise celui enregistré dans la session.
     */
    public function create(
        Request $request,
        ?int $journeyId = null
    ): View|RedirectResponse {
        $beneficiary = $this->getSessionBeneficiary($request);

        if (!$beneficiary) {
            return redirect()
                ->route('beneficiary.resume.form')
                ->with('error', 'Veuillez retrouver votre dossier avant de déposer un commentaire.');
        }

        $journey = $this->resolveJourney(
            $request,
            $beneficiary,
            $journeyId
        );

        $journeys = $beneficiary->journeys()
            ->latest('started_at')
            ->get();

        return view('pages.beneficiary.feedbacks.create', [
            'beneficiary' => $beneficiary,
            'journey' => $journey,
            'journeys' => $journeys,
        ]);
    }

    /**
     * Enregistre le commentaire du bénéficiaire.
     */
    public function store(
        Request $request,
        ?int $journeyId = null
    ): RedirectResponse {
        $beneficiary = $this->getSessionBeneficiary($request);

        if (!$beneficiary) {
            return redirect()
                ->route('beneficiary.resume.form')
                ->with('error', 'Votre session a expiré. Veuillez retrouver votre dossier.');
        }

        $journey = $this->resolveJourney(
            $request,
            $beneficiary,
            $journeyId
        );

        $validated = $request->validate([
            'type' => [
                'required',
                'in:' . Feedback::TYPE_PRIVATE . ',' . Feedback::TYPE_TESTIMONIAL,
            ],
            'rating' => [
                'nullable',
                'integer',
                'between:1,5',
            ],
            'comment' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
            'publication_consent' => [
                'required_if:type,' . Feedback::TYPE_TESTIMONIAL,
                'accepted_if:type,' . Feedback::TYPE_TESTIMONIAL,
            ],
            'display_name' => [
                'nullable',
                'string',
                'max:120',
            ],
        ], [
            'type.required' => 'Veuillez préciser le type de commentaire.',
            'type.in' => 'Le type de commentaire sélectionné est invalide.',
            'rating.between' => 'La note doit être comprise entre 1 et 5.',
            'comment.required' => 'Veuillez saisir votre commentaire.',
            'comment.min' => 'Votre commentaire doit contenir au moins 5 caractères.',
            'comment.max' => 'Votre commentaire ne peut pas dépasser 5 000 caractères.',
            'publication_consent.required_if' => 'Vous devez confirmer votre accord pour publier ce témoignage.',
            'publication_consent.accepted_if' => 'Votre accord explicite est nécessaire pour publier ce témoignage.',
        ]);

        $isTestimonial = $validated['type'] === Feedback::TYPE_TESTIMONIAL;

        $beneficiary->feedbacks()->create([
            'journey_id' => $journey?->id,
            'type' => $validated['type'],
            'rating' => $validated['rating'] ?? null,
            'comment' => trim($validated['comment']),

            // Le consentement n'est enregistré que pour un témoignage.
            'publication_consent' => $isTestimonial,
            'publication_consent_at' => $isTestimonial ? now() : null,

            // Aucun nom réel n'est récupéré automatiquement.
            'display_name' => $isTestimonial
                ? ($validated['display_name'] ?? null)
                : null,

            // La validation et la publication restent réservées à l'administration.
            'status' => Feedback::STATUS_PENDING,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'published_at' => null,
        ]);

        return redirect()
            ->route('beneficiary.feedback.success')
            ->with('feedback_submitted', true);
    }

    /**
     * Confirme la soumission du commentaire.
     */
    public function success(Request $request): View|RedirectResponse
    {
        if (!$request->session()->pull('feedback_submitted', false)) {
            return redirect()
                ->route('beneficiary.feedback.create');
        }

        return view('pages.beneficiary.feedbacks.success');
    }

    /**
     * Vérifie l'identité du bénéficiaire à partir de la session.
     */
    private function getSessionBeneficiary(Request $request): ?Beneficiary
    {
        $beneficiaryId = $request->session()->get('beneficiary_id');
        $reference = $request->session()->get('beneficiary_reference');

        if (!$beneficiaryId || !$reference) {
            return null;
        }

        $beneficiary = Beneficiary::query()
            ->whereKey($beneficiaryId)
            ->where('reference', $reference)
            ->first();

        if (!$beneficiary) {
            $request->session()->forget([
                'beneficiary_id',
                'beneficiary_reference',
                'beneficiary_journey_id',
            ]);

            return null;
        }

        return $beneficiary;
    }

    /**
     * Résout et vérifie le parcours associé au commentaire.
     *
     * Un parcours explicite dans l'URL est prioritaire.
     * Sinon, le parcours de la session est utilisé.
     * Sans parcours, le commentaire est général.
     */
    private function resolveJourney(
        Request $request,
        Beneficiary $beneficiary,
        ?int $journeyId = null
    ): ?Journey {
        $journeyId ??= $request->session()->get('beneficiary_journey_id');

        if (!$journeyId) {
            return null;
        }

        $journey = Journey::query()
            ->whereKey($journeyId)
            ->where('beneficiary_id', $beneficiary->id)
            ->first();

        abort_if(
            !$journey,
            404,
            'Le parcours associé à ce commentaire est introuvable.'
        );

        return $journey;
    }
}
