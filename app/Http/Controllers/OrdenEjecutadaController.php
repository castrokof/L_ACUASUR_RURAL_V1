<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManagerStatic as Image;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log; // Importa la clase Log
use App\Models\Admin\Photos;
use App\Models\Admin\Orden_ejecutada;
use Illuminate\Support\Facades\Storage;


class OrdenEjecutadaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function medidorejecutado(Request $request)
  {   
   
     
   
    
 
        
        // Variables enviadas desde movil
     
     $id_orden = $request->id;
     $Estado = $request->tipo;
     $urlfoto1=$request->campoFoto;
     $critica1 = $request->critica;
     $causa = $request->causal;
     $causades = $request->texcausa;
     $observacion = $request->observ;
     $observaciondes = $request->texobser;
     $Lec = $request->lectact;
     $latitud = $request->latitud;
     $longitud = $request->longitud;
     $dateejec = Carbon::createFromFormat('d/m/Y H:i:s', $request->ffinlec);//Carbon::parse(date_format($request->ffinlec,'d/m/Y H:i:s'));
     $dateejemplo = $request->ffinlec;
     
     
   
   DB::beginTransaction();
   
   $lectura_ejecutada = DB::table('orden_ejecutada')->where(id,$id_orden)->count();
   
    try {
        
        
   
   if($lectura_ejecutada <= 0 || $lectura_ejecutada == '' || $lectura_ejecutada == null){
       
        if($urlfoto1 != null || $urlfoto1 != ""){ 
               
                $imagen1 = base64_decode($urlfoto1);
                $imagen_name1 = $id_orden.'_1.jpg';
                $path1 = public_path('/imageneslectura/'.$imagen_name1);
                file_put_contents($path1, $imagen1);
                $img1 = Image::make(public_path('imageneslectura/'.$imagen_name1)); 
                $textimage = $dateejec;
                $img1->resize(640, 480);
                $img1->text($textimage, 10, 35,
                 function($font){ 
                   $font->size(24);
                   $font->file(public_path('font/OpenSans-Regular.ttf'));
                   $font->color('#f1f505'); 
                   $font->align('left'); 
                   $font->valign('bottom'); 
                   $font->angle(0); }); 
                $img1->save(public_path('imageneslectura/'.$imagen_name1)); 
                
                $url1='imageneslectura/'.$imagen_name1;
                
                $sinfoto="con foto";
            }      
       
       
                $orden = DB::table('orden_ejecutada')
                      ->insert([
                      'id' => $id_orden,
                      'ordenejecutada_id' => $id_orden,
                      'suscriptor' => (($request->suscriptor == null) ? "sinsus":$request->suscriptor) ,
                      'usuario' => (($request->usuario == null) ? "sinuser":$request->usuario), 
                      'tipo_usuario' => 'movil',
                      'fecha_de_ejecucion' => $dateejec,
                      'new_medidor' => null,
                      'Lect_Actual' => $Lec,
                      'Cons_Act' => $request->consumo,
                      'Comentario' => $request->observg,
                      'Critica' => $critica1,
                      'Desviacion' => null,
                      'coordenada' => null,
                      'latitud' => $latitud,
                      'longitud' => $longitud,
                      'estado' => 'EJECUTADO',
                      'estado_id' => $Estado,
                      'foto1' => (($url1 == "") ? "":$url1),
                      'foto2' => null,
                      'futuro1' => null,
                      'futuro2' => 0,
                      'futuro3' => $causa,
                      'futuro4' => 0,
                      'futuro5' => $observacion,
                      'futuro6' => $dateejemplo,
                      'created_at'=>now()
                                               
                        ]);
                        
                        // Guardar el registro en el log
                    $logMessage = "Registro recibido: " . json_encode($request->all()) . ' Orden: ' . $id_orden;
                    Log::info($logMessage);
                    
                      
             
             
             if($orden){
                     
                  DB::table('ordenescu')
                            ->where('id','=',$id_orden)
                            ->update([
                              'Lect_Actual' => $Lec,
                              'Cons_Act' => $request->consumo,
                              'Critica' => $critica1,
                              'fecha_de_ejecucion' => $dateejec,
                              'foto1' => (($url1 == "") ? "":$url1),
                              'foto2' => null,  
                              'Coordenada' =>  null,
                              'Latitud' => $latitud,
                              'Longitud' => $longitud,
                              'Estado_des' => 'EJECUTADO',
                              'Estado' => $Estado,
                              'Causa_id' => $causa,
                              'Observacion_id' =>$observacion,
                              'Causa_des' => $causades,
                              'Observacion_des' => $observaciondes,
                              'new_medidor' => $request->observg,
                              'updated_at'=>now()
                             
                            ]);
                    
                    DB::commit();         
                             // Guardar el registro en el log
                    $logMessage = "Registro recibido en cu y commit ok: " . json_encode($request->all());
                    Log::info($logMessage);
                      
                    
                        
                    return response()->json('ok lectura cargada en servidor' , 200);
                        
                       
                         
                      }
                      
                      
                     
                      
            
                    }else{
                        
                        
                        
                $this->guardarFotoEnTabla($id_orden);        
                        
                    
                    
               if($urlfoto1 != null || $urlfoto1 != ""){ 
               
                $imagen1 = base64_decode($urlfoto1);
                $imagen_name1 = $id_orden.'_1.jpg';
                $path1 = public_path('/imageneslectura/'.$imagen_name1);
                file_put_contents($path1, $imagen1);
                $img1 = Image::make(public_path('imageneslectura/'.$imagen_name1)); 
                $textimage = $dateejec;
                $img1->resize(640, 480);
                $img1->text($textimage, 10, 35,
                 function($font){ 
                   $font->size(24);
                   $font->file(public_path('font/OpenSans-Regular.ttf'));
                   $font->color('#f1f505'); 
                   $font->align('left'); 
                   $font->valign('bottom'); 
                   $font->angle(0); }); 
                $img1->save(public_path('imageneslectura/'.$imagen_name1)); 
                
                $url1='imageneslectura/'.$imagen_name1;
                
                $sinfoto="con foto";
                 }      
           
            
            
            
                      $ordenupdate = DB::table('orden_ejecutada')
                      ->where('id','=',$id_orden)
                      ->update([
                      'suscriptor' => (($request->suscriptor == null) ? "sinsus":$request->suscriptor) ,
                      'usuario' => (($request->usuario == null) ? "sinuser":$request->usuario), 
                      'tipo_usuario' => 'movil',
                      'fecha_de_ejecucion' => $dateejec,
                      'new_medidor' => null,
                      'Lect_Actual' => $Lec,
                      'Cons_Act' => $request->consumo,
                      'Comentario' => $request->observg,
                      'Critica' => $critica1,
                      'Desviacion' => null,
                      'coordenada' => null,
                      'latitud' => $latitud,
                      'longitud' => $longitud,
                      'estado' => 'EJECUTADO',
                      'estado_id' => $Estado,
                      'foto1' => (($url1 == "") ? "":$url1),
                      'foto2' => null,
                      'futuro1' => "update",
                      'futuro2' => 0,
                      'futuro3' => $causa,
                      'futuro4' => 0,
                      'futuro5' => $observacion,
                      'futuro6' => $dateejemplo,
                      'updated_at'=>now()
                                               
                        ]);
                        
                        // Guardar el registro en el log
                    $logMessage = "Registro recibido UPDATE: " . json_encode($request->all()) . ' Orden: ' . $id_orden;
                    
                    Log::info($logMessage);
                    
                      
             
             
             if($ordenupdate){
                     
                  DB::table('ordenescu')
                            ->where('id','=',$id_orden)
                            ->update([
                              'Lect_Actual' => $Lec,
                              'Cons_Act' => $request->consumo,
                              'Critica' => $critica1,
                              'fecha_de_ejecucion' => $dateejec,
                              'foto1' => (($url1 == "") ? "":$url1),
                              'foto2' => "update",  
                              'Coordenada' =>  null,
                              'Latitud' => $latitud,
                              'Longitud' => $longitud,
                              'Estado_des' => 'EJECUTADO',
                              'Estado' => $Estado,
                              'Causa_id' => $causa,
                              'Observacion_id' =>$observacion,
                              'Causa_des' => $causades,
                              'Observacion_des' => $observaciondes,
                              'new_medidor' => $request->observg,
                              'updated_at'=>now()
                             
                            ]);
                    
                    DB::commit();        
                             // Guardar el registro en el log
                    $logMessage = "Registro actualizado con commit: " . json_encode($request->all());
                    Log::info($logMessage);
                      
                     return response()->json('ok lectura cargada en servidor' , 200);
            
                         
                      }
                      
                      
                     
                    
                    
                 
                        }
                        
    }catch (\Exception $e) {
        
        DB::rollback();
        
         $logMessage = "Registro con errores: " . $e->getMessage();
          
          Log::error($logMessage);
          
          // Devolver una respuesta JSON con el mensaje de error
          return response()->json(['error' => $e->getMessage()], 500);
         
        
        
        
        
    }            
                        
            
            
    
  }
  
            public function guardarFotoEnTabla($id) {
                // Obtener la orden ejecutada por su ID
                $orden = Orden_ejecutada::findOrFail($id);
                
                
            
                // Obtener el nombre de la foto desde la orden ejecutada
                $nombreFoto = $orden->foto1; 
                
                // Si el nombre de la foto no está vacío
                if ($nombreFoto) {
                    // Construir la ruta completa de la imagen en el sistema de archivos
                    $rutaFoto = public_path($nombreFoto);
            
                    // Verificar si la imagen existe en la ruta especificada
                    if (file_exists($rutaFoto)) {
                        // Leer el contenido de la imagen como un objeto binario
                        $contenidoImagen = file_get_contents($rutaFoto);
            
                        // Crear una nueva instancia de Photos
                        $photo = new Photos;
            
                        // Guardar el objeto binario de la imagen en el campo 'foto' de la tabla 'photos'
                        $photo->photo_data = $contenidoImagen;
                        $photo->id_orden_ejecutada = $id;
            
                        // Guardar la instancia de Photo en la base de datos
                        $photo->save();
            
                        // Devolver un mensaje de éxito, redireccionar o cualquier otra lógica que desees
                        
                         $logMessage = "Registro actualizado en fotos " . $id;
                          Log::info($logMessage);
                      
                        //return 'La foto se ha guardado en la tabla photos correctamente.';
                    } else {
                        // Si la imagen no existe, puedes devolver un mensaje de error o una vista alternativa
                       
                        $logMessage = 'La foto no existe en la ruta especificada.' . $id . $nombreFoto;
                         Log::info($logMessage);
                    }
                } else {
                    // Si no se encontró la foto, puedes devolver un mensaje de error o una vista alternativa
                    $logMessage = 'No se encontró la foto.' . $id;
                      Log::info($logMessage);
                   
                }
            }
  
  
}
