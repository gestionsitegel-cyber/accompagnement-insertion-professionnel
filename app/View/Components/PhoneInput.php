<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PhoneInput extends Component
{
    public function render(): View|Closure|string
    {
        return view('components.phone-input');
    }
}