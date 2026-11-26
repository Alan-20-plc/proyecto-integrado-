<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutChileno implements ValidationRule
{
    public static function normalizar(string $rut): string
    {
        $rutNormalizado = preg_replace('/[.\s\p{Z}]+/u', '', trim($rut));

        return strtolower($rutNormalizado ?? $rut);
    }

    public static function esFormato(string $rut): bool
    {
        return preg_match('/^[1-9][0-9]{0,7}-[0-9k]$/', self::normalizar($rut)) === 1;
    }

    public static function esValido(string $rut): bool
    {
        $rutNormalizado = self::normalizar($rut);

        if (preg_match('/^([1-9][0-9]{0,7})-([0-9k])$/', $rutNormalizado, $coincidencias) !== 1) {
            return false;
        }

        $suma = 0;
        $multiplicador = 2;

        for ($indice = strlen($coincidencias[1]) - 1; $indice >= 0; $indice--) {
            $suma += (int) $coincidencias[1][$indice] * $multiplicador;
            $multiplicador = $multiplicador === 7 ? 2 : $multiplicador + 1;
        }

        $resultado = 11 - ($suma % 11);
        $digitoVerificador = match ($resultado) {
            11 => '0',
            10 => 'k',
            default => (string) $resultado,
        };

        return $coincidencias[2] === $digitoVerificador;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        if (! self::esValido($value)) {
            $sujeto = match ($attribute) {
                'cliente_rut' => 'del contratante',
                'rut_asociado' => 'asociado',
                'difunto_rut', 'rut_fallecido' => 'del fallecido',
                default => 'ingresado',
            };

            $fail("El RUT {$sujeto} no es válido. Revise el número y su dígito verificador.");
        }
    }
}
