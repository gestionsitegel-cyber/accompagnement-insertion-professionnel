<?php

namespace App\View\Components\Public;

use App\Models\Feedback;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TestimonialsCarousel extends Component
{
    public function render(): View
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
            ->limit(8)
            ->get();

        return view('components.public.testimonials-carousel', [
            'testimonials' => $testimonials,
        ]);
    }
}
