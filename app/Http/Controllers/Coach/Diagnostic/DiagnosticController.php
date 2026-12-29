<?php

namespace App\Http\Controllers\Coach\Diagnostic;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\CoachAssignment;
use Illuminate\Http\Request;

class DiagnosticController extends Controller
{
    /**
     * Liste les bénéficiaires affectés au coach
     * pour accéder à leurs évaluations diagnostiques.
     */
    public function index(Request $request)
    {
        $coachId = auth()->id();

        $search = $request->input('search');

        $beneficiaryIds = CoachAssignment::query()
            ->where('coach_id', $coachId)
            ->where('status', CoachAssignment::STATUS_ACTIVE)
            ->pluck('beneficiary_id');

        $query = Beneficiary::query()
            ->whereIn('id', $beneficiaryIds)
            ->with('entreprise');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $beneficiaries = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'coach.diagnostics.index',
            compact('beneficiaries', 'search')
        );
    }
}
