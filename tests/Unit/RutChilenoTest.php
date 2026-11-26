<?php

namespace Tests\Unit;

use App\Rules\RutChileno;
use PHPUnit\Framework\TestCase;

class RutChilenoTest extends TestCase
{
    public function test_normaliza_puntos_espacios_y_k_mayuscula(): void
    {
        $this->assertSame('12345678-k', RutChileno::normalizar(' 12.345.678 - K '));
    }

    public function test_acepta_el_digito_verificador_calculado_por_modulo_11(): void
    {
        $this->assertTrue(RutChileno::esValido('32.345.678-K'));
        $this->assertTrue(RutChileno::esValido('6.432.198-6'));
    }

    public function test_rechaza_un_digito_verificador_incorrecto_y_un_formato_invalido(): void
    {
        $this->assertFalse(RutChileno::esValido('12.345.678-K'));
        $this->assertFalse(RutChileno::esValido('12345678k'));
        $this->assertFalse(RutChileno::esValido('0-0'));
    }
}
