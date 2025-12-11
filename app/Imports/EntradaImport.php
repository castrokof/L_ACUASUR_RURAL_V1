<?php

namespace App\Imports;

use App\Models\Admin\Entrada;
use App\Models\Admin\Archivo;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class EntradaImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public $data;
    private $primeraEjecucion = true;
    private $ciclo;
    private $periodo;
    private $year;
    private $mes;
   
    public function collection(Collection $rowscoll)
    {
        // Validar que hay datos
        if ($rowscoll->isEmpty()) {
            return;
        }

        // Obtener información del archivo desde la primera fila (solo en el primer chunk)
        if ($this->primeraEjecucion) {
            $primeraFila = $rowscoll->first();
            $this->ciclo = $primeraFila['ciclo'];
            $this->year = $primeraFila['year'];
            $this->mes = $primeraFila['mes'];
            $this->periodo = $this->year . $this->mes;

            // Verificar si hay duplicados (UNA SOLA CONSULTA)
            $suscriptoresExcel = $rowscoll->pluck('suscriptor')->unique()->toArray();
            
            $suscriptoresExistentes = Entrada::where('Ciclo', $this->ciclo)
                ->where('Periodo', $this->periodo)
                ->whereIn('Suscriptor', $suscriptoresExcel)
                ->pluck('Suscriptor')
                ->toArray();

            // Si hay duplicados, registrar y salir
            if (!empty($suscriptoresExistentes)) {
                $total = Entrada::where('Ciclo', $this->ciclo)
                    ->where('Periodo', $this->periodo)
                    ->count();

                Archivo::create([
                    'nombre' => $this->periodo . now(),
                    'fecha' => now(),
                    'registros' => $total,
                    'periodo' => $this->periodo,
                    'estado' => 'Repetido',
                    'zona' => $this->ciclo,
                    'usuario' => auth()->user()->usuario,
                    'cantidad' => 0
                ]);
                
                $this->data = 2;
                return;
            }

            $this->primeraEjecucion = false;
        }

        // Si ya se detectaron duplicados, no continuar
        if ($this->data === 2) {
            return;
        }

        // Preparar datos para inserción masiva
        $datosParaInsertar = [];
        
        foreach ($rowscoll as $fila) {
            $datosParaInsertar[] = [
                'Ciclo' => $fila['ciclo'],
                'Suscriptor' => $fila['suscriptor'], 
                'Nombre' => $fila['usuario'],
                'Apell' => 'APELLIDO', 
                'Ref_Medidor' => trim($fila['medidor']),
                'Direccion' => $fila['direccion'],
                'LA' => $fila['lec_anterior'],
                'Promedio' => $fila['promedio'], 
                'recorrido' => $fila['consecutivo'],
                'uso' => NULL,
                'estrato' => NULL,
                'Año' => $fila['year'],
                'Mes' => $fila['mes'],
                'id_Ruta' => $fila['ruta'],
                'Periodo' => $fila['year'] . $fila['mes'],
                'consecutivoRuta' => $fila['consecutivo'],
                'consecutivo_int' => $fila['consecutivo'], 
                'Ruta' => $fila['consecutivo'] . '_' . $fila['suscriptor'] . 'RUTA', 
                'Tope' => $fila['tope'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // Insertar todos los registros del chunk de una vez
        if (!empty($datosParaInsertar)) {
            DB::table('entrada')->insert($datosParaInsertar);
        }
    }

    /**
     * Procesa el Excel en chunks de 1000 filas
     * Esto evita problemas de memoria con archivos grandes
     */
    public function chunkSize(): int
    {
        return 1000;
    }

    /**
     * Método que se ejecuta después de procesar todo el archivo
     */
    public function __destruct()
    {
        // Crear registro de archivo exitoso solo si no hubo duplicados
        if ($this->data !== 2 && isset($this->ciclo) && isset($this->periodo)) {
            $totalInsertado = Entrada::where('Ciclo', $this->ciclo)
                ->where('Periodo', $this->periodo)
                ->count();

            if ($totalInsertado > 0) {
                Archivo::create([
                    'nombre' => $this->periodo . now(),
                    'fecha' => now(),
                    'registros' => $totalInsertado,
                    'periodo' => $this->periodo,
                    'estado' => 'Cargado',
                    'zona' => $this->ciclo,
                    'usuario' => auth()->user()->usuario,
                    'cantidad' => $totalInsertado
                ]);
                
                $this->data = 1;
            }
        }
    }
}