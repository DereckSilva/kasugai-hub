<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Padrão de senha da empresa e do cliente (issue #47): pelo menos 8 caracteres,
 * com 1 letra maiúscula, 1 número e 1 símbolo. Informa cada exigência que faltar.
 */
class StrongPassword implements ValidationRule
{
    public const int MIN_LENGTH = 8;

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('A :attribute informada não é válida.');

            return;
        }

        if (mb_strlen($value) < self::MIN_LENGTH) {
            $fail('A :attribute precisa ter pelo menos '.self::MIN_LENGTH.' caracteres.');
        }

        if (preg_match('/\p{Lu}/u', $value) !== 1) {
            $fail('A :attribute precisa ter pelo menos 1 letra maiúscula.');
        }

        if (preg_match('/\p{N}/u', $value) !== 1) {
            $fail('A :attribute precisa ter pelo menos 1 número.');
        }

        if (preg_match('/[^\p{L}\p{N}\s]/u', $value) !== 1) {
            $fail('A :attribute precisa ter pelo menos 1 símbolo.');
        }
    }
}
