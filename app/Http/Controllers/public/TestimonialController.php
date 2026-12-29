<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * Affiche les témoignages publiés sur le site.
     */
    public function index(): View
    {
        $testimonials = Feedback::query()
            ->published()
            ->select([
                'id',
                'rating',
                'comment',
                'display_name',
                'published_at',
            ])
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('public.testimonials.index', compact('testimonials'));
    }
}
