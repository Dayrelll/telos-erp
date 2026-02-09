<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CnpjRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $cnpj = preg_replace('/\D/', '', $value);

        if (strlen($cnpj) != 14 || preg_match('/(\d)\1{13}/', $cnpj)) {
            $fail('CNPJ inválido.');
            return;
        }

        $calc = function ($cnpj, $pos) {
            $sum = 0;
            $weight = $pos - 7;
            for ($i = 0; $i < $pos - 1; $i++) {
                $sum += $cnpj[$i] * $weight--;
                if ($weight < 2) $weight = 9;
            }
            $rest = $sum % 11;
            return ($rest < 2) ? 0 : 11 - $rest;
        };

        if ($calc($cnpj, 13) != $cnpj[12] || $calc($cnpj, 14) != $cnpj[13]) {
            $fail('CNPJ inválido.');
        }
    }
}
