<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Valida o CNPJ numérico e o alfanumérico (em vigor desde julho de 2026).
 *
 * Espera o valor já sem máscara e em maiúsculas: 12 caracteres alfanuméricos
 * seguidos de 2 dígitos verificadores, calculados pelo módulo 11 sobre o valor
 * ASCII de cada caractere menos 48.
 */
class Cnpj implements ValidationRule
{
    private const array FIRST_DIGIT_WEIGHTS = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    private const array SECOND_DIGIT_WEIGHTS = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! $this->isValid($value)) {
            $fail('O :attribute informado não é válido.');
        }
    }

    private function isValid(string $cnpj): bool
    {
        if (preg_match('/^[0-9A-Z]{12}[0-9]{2}$/', $cnpj) !== 1) {
            return false;
        }

        if (count(array_unique(str_split($cnpj))) === 1) {
            return false;
        }

        $base = substr($cnpj, 0, 12);
        $firstDigit = $this->checkDigit($base, self::FIRST_DIGIT_WEIGHTS);
        $secondDigit = $this->checkDigit($base.$firstDigit, self::SECOND_DIGIT_WEIGHTS);

        return substr($cnpj, 12) === $firstDigit.$secondDigit;
    }

    /**
     * @param  list<int>  $weights
     */
    private function checkDigit(string $characters, array $weights): string
    {
        $sum = 0;

        foreach (str_split($characters) as $position => $character) {
            $sum += (ord($character) - 48) * $weights[$position];
        }

        $remainder = $sum % 11;

        return (string) ($remainder < 2 ? 0 : 11 - $remainder);
    }
}
