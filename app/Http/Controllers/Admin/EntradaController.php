<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admin\Archivo;
use App\Models\Admin\Entrada;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ValidacionArchivo;
use App\Imports\EntradaImport;
use Illuminate\Support\Facades\Log;

class EntradaController extends Controller
{
    public function guardar(Request $request)
    {     
        if($request->ajax()){
            $file = $request->file('file'); 
            
            if($file == null){
                return response()->json(['mensaje' => 'vacio']);
            }
            
            $name = time() . $file->getClientOriginalName();  
            $destinationPath = public_path('xlsxin/');
            $file->move($destinationPath, $name);
            $path = $destinationPath . $name;
            
            // Inicializar variable
            $rows1 = null;
            
            try {
                $pruebas = new EntradaImport;       
                Excel::import($pruebas, $path);
                
                // Obtener el resultado
                $rows1 = $pruebas->data;
                
                // Log para debug (puedes comentar después)
                Log::info('Resultado de importación: ' . $rows1);
                
            } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                $failures = $e->failures();
                Log::error('Error de validación en importación', ['failures' => $failures]);
                return response()->json([
                    'mensaje' => 'error_validacion',
                    'errores' => $failures
                ]);
            } catch (\Exception $e) {
                Log::error('Error en importación: ' . $e->getMessage());
                return response()->json([
                    'mensaje' => 'error',
                    'error' => $e->getMessage()
                ]);
            }
            
            // Evaluar resultado
            if($rows1 == 1){
                return response()->json(['mensaje' => 'ok'], 200);
            } else if($rows1 == 2){
                return response()->json(['mensaje' => 'ng'], 200);
            } else {
                // Si no es ni 1 ni 2, algo salió mal
                Log::warning('Resultado inesperado: ' . $rows1);
                return response()->json([
                    'mensaje' => 'error_desconocido',
                    'data' => $rows1
                ], 200);
            }
        }
        
        return response()->json(['mensaje' => 'no_ajax']);
    }
   
    public function importaExcel(Request $request)
    {
        $file = $request->file('file');             
        $name = time() . $file->getClientOriginalName();  
        
        $destinationPath = public_path('xlsxin/');
        $file->move($destinationPath, $name);
        $path = $destinationPath . $name;
        
        try {
            $import = new EntradaImport;
            Excel::import($import, $path);
            
            // Retornar el resultado
            return $import->data == 1 ? 1 : 2;
            
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            Log::error('Error de validación', ['failures' => $failures]);
            return 2;
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            return 2;
        }
    }         
}