<?php

namespace App\Rules;

use App\Support\PhoneNormalizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class CelularBrasileiro implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('O número de celular não é válido.');

            return;
        }

        $normalizedPhone = PhoneNormalizer::normalize($value);

        if ($normalizedPhone === '' || strlen($normalizedPhone) !== 11 || substr($normalizedPhone, 0, 1) === '0' || substr($normalizedPhone, 2, 1) !== '9') {
            $fail('O número de celular não é válido.');
        }
    }
}
