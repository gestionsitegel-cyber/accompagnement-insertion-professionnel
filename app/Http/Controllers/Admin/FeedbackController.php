<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Liste des commentaires avec filtres.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:private_feedback,testimonial'],
            'status' => ['nullable', 'in:pending,approved,rejected,archived'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'search' => ['nullable', 'string', 'max:150'],
            'journey_id' => ['nullable', 'integer', 'exists:journeys,id'],
        ]);

        $query = Feedback::query()
            ->with([
                'beneficiary',
                'journey',
                'reviewer',
            ])
            ->latest();

        $journeys = Journey::query()
            ->with('beneficiary:id,first_name,last_name,reference')
            ->latest()
            ->get();

        if (!empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        if (!empty($validated['journey_id'])) {
            $query->where('journey_id', $validated['journey_id']);
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhere('display_name', 'like', "%{$search}%")
                    ->orWhereHas('beneficiary', function ($beneficiaryQuery) use ($search) {
                        $beneficiaryQuery->where(function ($subQuery) use ($search) {
                            $subQuery
                                ->where('reference', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                    });
            });
        }

        $feedbacks = $query
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => Feedback::count(),
            'pending' => Feedback::where('status', Feedback::STATUS_PENDING)->count(),
            'approved' => Feedback::where('status', Feedback::STATUS_APPROVED)->count(),
            'rejected' => Feedback::where('status', Feedback::STATUS_REJECTED)->count(),
            'published' => Feedback::published()->count(),
        ];

        return view('admin.feedbacks.index', compact(
            'feedbacks',
            'statistics',
            'journeys'
        ));
    }

    /**
     * Détail d'un commentaire.
     */
    public function show(Feedback $feedback): View
    {
        $feedback->load([
            'beneficiary',
            'journey.administrativeDossier',
            'journey.steps',
            'reviewer',
        ]);

        return view('admin.feedbacks.show', compact('feedback'));
    }

    /**
     * Approuve un commentaire après modération.
     *
     * L'approbation ne déclenche jamais automatiquement
     * la publication publique.
     */
    public function approve(Feedback $feedback): RedirectResponse
    {
        if ($feedback->status === Feedback::STATUS_ARCHIVED) {
            return back()->with(
                'error',
                'Un commentaire archivé ne peut pas être approuvé.'
            );
        }

        $feedback->update([
            'status' => Feedback::STATUS_APPROVED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => null,
        ]);

        return back()->with(
            'success',
            'Le commentaire a été approuvé. Il n’est pas encore publié.'
        );
    }

    /**
     * Rejette un commentaire.
     */
    public function reject(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'status' => Feedback::STATUS_REJECTED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => null,
        ]);

        return back()->with(
            'success',
            'Le commentaire a été rejeté.'
        );
    }

    /**
     * Archive un commentaire.
     */
    public function archive(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'status' => Feedback::STATUS_ARCHIVED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'published_at' => null,
        ]);

        return back()->with(
            'success',
            'Le commentaire a été archivé.'
        );
    }

    /**
     * Publie un témoignage approuvé avec consentement explicite.
     */
    public function publish(Feedback $feedback): RedirectResponse
    {
        if (!$feedback->canBePublished()) {
            return back()->with(
                'error',
                'Ce commentaire ne peut pas être publié. Vérifiez son type, son approbation et le consentement du bénéficiaire.'
            );
        }

        $feedback->update([
            'published_at' => now(),
        ]);

        return back()->with(
            'success',
            'Le témoignage est maintenant publié sur le site.'
        );
    }

    /**
     * Retire un témoignage de l'affichage public.
     *
     * Le statut approuvé est conservé.
     */
    public function unpublish(Feedback $feedback): RedirectResponse
    {
        $feedback->update([
            'published_at' => null,
        ]);

        return back()->with(
            'success',
            'Le témoignage a été retiré de l’affichage public.'
        );
    }
}
