<?php

namespace App\Console\Commands;

use App\Rules\RutChileno;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

#[Signature('ruts:normalizar {--dry-run : Mostrar los cambios sin modificar la base de datos}')]
#[Description('Normaliza los RUT guardados sin combinar ni eliminar registros')]
class NormalizarRuts extends Command
{
    private const COLUMNAS_RUT = [
        'clientes_contratantes' => ['columna' => 'rut', 'unica' => true],
        'difuntos' => ['columna' => 'rut_difunto', 'unica' => true],
        'documentos_papeleo' => ['columna' => 'rut_asociado', 'unica' => false],
    ];

    public function handle(): int
    {
        $vistaPrevia = $this->option('dry-run');

        try {
            $resultado = DB::transaction(function () use ($vistaPrevia): array {
                $cambios = [];
                $gruposUnicos = [];

                foreach (self::COLUMNAS_RUT as $tabla => $configuracion) {
                    $columna = $configuracion['columna'];
                    $filas = DB::table($tabla)
                        ->whereNotNull($columna)
                        ->select(['id', $columna])
                        ->lockForUpdate()
                        ->get();

                    foreach ($filas as $fila) {
                        $rutActual = (string) $fila->{$columna};
                        $rutNormalizado = RutChileno::normalizar($rutActual);

                        if (! RutChileno::esFormato($rutNormalizado)) {
                            continue;
                        }

                        if ($configuracion['unica']) {
                            $gruposUnicos[$tabla][$rutNormalizado][] = (int) $fila->id;
                        }

                        if ($rutActual !== $rutNormalizado) {
                            $cambios[] = [
                                'tabla' => $tabla,
                                'columna' => $columna,
                                'id' => (int) $fila->id,
                                'valor' => $rutNormalizado,
                            ];
                        }
                    }
                }

                $conflictos = [];
                foreach ($gruposUnicos as $tabla => $grupos) {
                    foreach ($grupos as $ids) {
                        if (count($ids) > 1) {
                            $conflictos[] = ['tabla' => $tabla, 'ids' => $ids];
                        }
                    }
                }

                if ($conflictos) {
                    return ['conflictos' => $conflictos, 'cantidad' => 0];
                }

                if (! $vistaPrevia) {
                    foreach ($cambios as $cambio) {
                        DB::table($cambio['tabla'])
                            ->where('id', $cambio['id'])
                            ->update([$cambio['columna'] => $cambio['valor']]);
                    }
                }

                return ['conflictos' => [], 'cantidad' => count($cambios)];
            });
        } catch (QueryException $exception) {
            report($exception);
            $this->error('No se pudo completar la normalización; la transacción fue revertida.');

            return self::FAILURE;
        }

        if ($resultado['conflictos']) {
            foreach ($resultado['conflictos'] as $conflicto) {
                $this->line("{$conflicto['tabla']}: registros con RUT equivalente, IDs ".implode(', ', $conflicto['ids']));
            }

            $this->error('Se canceló la operación para evitar duplicados. No se modificaron datos.');

            return self::FAILURE;
        }

        if ($vistaPrevia) {
            $this->info("Vista previa: {$resultado['cantidad']} RUT se normalizarían; no se modificaron datos.");

            return self::SUCCESS;
        }

        $this->info("Se normalizaron {$resultado['cantidad']} RUT sin borrar ni combinar registros.");

        return self::SUCCESS;
    }
}
