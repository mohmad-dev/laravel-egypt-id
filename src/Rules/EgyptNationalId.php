<?php

declare(strict_types=1);

namespace MohmadDev\EgyptId\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use MohmadDev\EgyptId\EgyptId;

class EgyptNationalId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_numeric($value)) {
            $fail('The :attribute field must be a valid 14-digit Egyptian national ID.');

            return;
        }

        if (! EgyptId::isValid((string) $value)) {
            $fail('The :attribute field must be a valid 14-digit Egyptian national ID.');
        }
    }
}
