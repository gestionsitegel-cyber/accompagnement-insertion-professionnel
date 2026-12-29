<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BeninPhoneNumber implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!is_string($value) || !preg_match('/^22901[0-9]{8}$/', $value)) {
            $fail('Le numéro de téléphone doit respecter le format 22901XXXXXXXX.');
        }
    }
}