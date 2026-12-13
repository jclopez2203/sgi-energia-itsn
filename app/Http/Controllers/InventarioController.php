<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\User; // Importante para obtener usuarios del sistema
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventarioController extends Controller
{
    /**
     * Muestra la lista de inventarios con filtros y datos para los formularios
     */
    public function index(Request $request)
    {
        $query = Inventario::query();

        // Filtro de búsqueda general
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('equipo', 'like', "%$search%")
                  ->orWhere('lugar', 'like', "%$search%")
                  ->orWhere('responsable', 'like', "%$search%")
                  ->orWhere('usuario_beneficiado', 'like', "%$search%");
            });
        }

        // Filtro por uso de energía
        if ($request->filled('uso_energia')) {
            $query->where('uso_energia', $request->uso_energia);
        }

        $inventarios = $query->orderBy('id', 'desc')->paginate(15);
        
        // --- OBTENCIÓN DE DATOS PARA LISTAS DESPLEGABLES (DATALISTS) ---
        
        // 1. Usos para el filtro principal y el formulario
        $usos = Inventario::select('uso_energia')->distinct()->whereNotNull('uso_energia')->pluck('uso_energia');

        // 2. Otras listas para el formulario de registro/edición
        $lugaresOpt = Inventario::select('lugar')->distinct()->whereNotNull('lugar')->pluck('lugar');
        $subareasOpt = Inventario::select('sub_area')->distinct()->whereNotNull('sub_area')->pluck('sub_area');
        $tiposOpt = Inventario::select('tipo_energia')->distinct()->whereNotNull('tipo_energia')->pluck('tipo_energia');
        $unidadesOpt = Inventario::select('unidad_energia')->distinct()->whereNotNull('unidad_energia')->pluck('unidad_energia');
        $usuariosOpt = Inventario::select('usuario_beneficiado')->distinct()->whereNotNull('usuario_beneficiado')->pluck('usuario_beneficiado');

        // 3. Responsables: Combinación de historial de inventario + Usuarios del sistema
        $respInventario = Inventario::select('responsable')->distinct()->whereNotNull('responsable')->pluck('responsable');
        
        $respSystem = collect([]);
        try {
            // Intentamos obtener usuarios del sistema si existe la tabla
            $respSystem = User::pluck('name'); 
        } catch (\Exception $e) {
            // Si falla, continuamos solo con los del inventario
        }

        // Unimos ambas colecciones, quitamos duplicados, ordenamos y reindexamos
        $responsablesOpt = $respInventario->merge($respSystem)->unique()->sort()->values();

        return view('admin.inventario.index', compact(
            'inventarios', 
            'usos', 
            'lugaresOpt', 
            'subareasOpt', 
            'tiposOpt', 
            'unidadesOpt', 
            'usuariosOpt', 
            'responsablesOpt'
        ));
    }

    /**
     * Guarda un nuevo registro manual
     */
    public function store(Request $request)
    {
        $request->validate([
            'lugar' => 'required|string',
            'equipo' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'prioridad' => 'required|in:no_requerida,complementaria,indispensable'
        ]);

        Inventario::create($request->all());

        return back()->with('success', 'Registro agregado correctamente.');
    }

    /**
     * Actualiza un registro existente
     */
    public function update(Request $request, Inventario $inventario)
    {
        $request->validate([
            'lugar' => 'required|string',
            'equipo' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'prioridad' => 'required|in:no_requerida,complementaria,indispensable'
        ]);

        $inventario->update($request->all());
        return back()->with('success', 'Registro actualizado correctamente.');
    }

    /**
     * Elimina un registro
     */
    public function destroy(Inventario $inventario)
    {
        $inventario->delete();
        return back()->with('success', 'Registro eliminado correctamente.');
    }

    /**
     * Importa datos desde Excel/CSV - MODO SEGURO (Solo agrega nuevos)
     */
    public function importarExcel(Request $request)
    {
        $request->validate([
            'archivo_excel' => 'required|file|mimes:csv,txt,xlsx,xls'
        ]);

        $file = $request->file('archivo_excel');
        $extension = strtolower($file->getClientOriginalExtension());
        
        DB::beginTransaction();
        try {
            // NOTA: Ya NO ejecutamos Inventario::truncate(); para proteger los datos actuales.
            
            $filas = [];
            
            if ($extension === 'csv' || $extension === 'txt') {
                $filas = $this->procesarCSV($file);
            } elseif ($extension === 'xlsx' || $extension === 'xls') {
                $filas = $this->procesarExcelOpenSpout($file);
            } else {
                throw new \Exception('Formato de archivo no soportado: ' . $extension);
            }
            
            if (empty($filas)) {
                throw new \Exception('No se pudieron leer datos del archivo.');
            }

            $contador = 0;
            $filasVacias = 0;
            $errores = [];
            
            // Contadores para el reporte final
            $nuevos = 0;
            $omitidos = 0;

            foreach ($filas as $row) {
                $contador++;
                
                if ($this->esFilaVacia($row)) {
                    $filasVacias++;
                    continue;
                }

                try {
                    $rowLimpia = [];
                    foreach ($row as $index => $cell) {
                        $rowLimpia[$index] = $this->limpiarCeldaInteligente($cell, $index);
                    }

                    $lugar = trim($rowLimpia[0] ?? '');
                    $equipo = trim($rowLimpia[3] ?? '');
                    $subArea = trim($rowLimpia[1] ?? '');
                    
                    if (empty($lugar) || empty($equipo)) {
                        $errores[] = "Fila $contador: Faltan datos críticos (lugar o equipo)";
                        continue;
                    }

                    // --- NUEVA LÓGICA: VERIFICAR DUPLICADOS ---
                    // Buscamos si ya existe un registro idéntico basado en campos clave
                    $existe = Inventario::where('lugar', $lugar)
                                        ->where('equipo', $equipo)
                                        ->where('sub_area', $subArea)
                                        ->exists();

                    if ($existe) {
                        // Si ya existe, lo ignoramos para no duplicar ni sobrescribir
                        $omitidos++;
                        continue; 
                    }

                    // --- SI NO EXISTE, PREPARAMOS LOS DATOS PARA INSERTAR ---
                    
                    // Determinar prioridad
                    $prioridad = 'complementaria';
                    $colNoReq = strtoupper(trim($rowLimpia[12] ?? ''));
                    $colComp = strtoupper(trim($rowLimpia[13] ?? ''));
                    $colIndisp = strtoupper(trim($rowLimpia[14] ?? ''));
                    
                    if (strpos($colNoReq, 'X') !== false) {
                        $prioridad = 'no_requerida';
                    } elseif (strpos($colIndisp, 'X') !== false) {
                        $prioridad = 'indispensable';
                    } elseif (strpos($colComp, 'X') !== false) {
                        $prioridad = 'complementaria';
                    }

                    // Procesar números
                    $cantidad = $this->extraerNumeroTolerante($rowLimpia[7] ?? 1);
                    $caracteristica = $this->extraerNumeroTolerante($rowLimpia[4] ?? 0);
                    $usoDiario = $this->extraerNumeroTolerante($rowLimpia[9] ?? 0);
                    $totalEnergia = $this->extraerNumeroTolerante($rowLimpia[8] ?? 0);
                    $consumoMensual = $this->extraerNumeroTolerante($rowLimpia[10] ?? 0);

                    $datos = [
                        'lugar'               => substr($lugar, 0, 500),
                        'sub_area'            => substr($subArea, 0, 500),
                        'uso_energia'         => substr($rowLimpia[2] ?? '', 0, 250),
                        'equipo'              => substr($equipo, 0, 1000),
                        'caracteristica'      => substr($rowLimpia[4] ?? '', 0, 500),
                        'unidad_energia'      => substr($rowLimpia[5] ?? '', 0, 100),
                        'tipo_energia'        => substr($rowLimpia[6] ?? '', 0, 100),
                        'cantidad'            => max(1, $cantidad),
                        'total_energia'       => round($totalEnergia, 4),
                        'uso_diario'          => round($usoDiario, 4),
                        'consumo_mensual'     => round($consumoMensual, 4),
                        'actividad'           => substr($rowLimpia[11] ?? '', 0, 500),
                        'prioridad'           => $prioridad,
                        'usuario_beneficiado' => substr($rowLimpia[15] ?? '', 0, 500),
                        'responsable'         => substr($rowLimpia[16] ?? '', 0, 500),
                        'notas'               => substr($rowLimpia[18] ?? '', 0, 2000),
                    ];

                    Inventario::create($datos);
                    $nuevos++;

                } catch (\Exception $e) {
                    $errores[] = "Fila $contador: Error - " . $e->getMessage();
                    continue;
                }
            }

            DB::commit();

            // Mensaje informativo detallado
            $mensaje = "✅ Proceso completado. ";
            if ($nuevos > 0) {
                $mensaje .= "Se agregaron $nuevos registros nuevos. ";
            } else {
                $mensaje .= "No se encontraron registros nuevos. ";
            }
            
            if ($omitidos > 0) {
                $mensaje .= "⚠️ Se omitieron $omitidos registros duplicados que ya existían.";
            }
            
            if (!empty($errores)) {
                $mensaje .= " ❌ Se encontraron " . count($errores) . " errores de formato.";
                session()->flash('import_errors', array_slice($errores, 0, 15));
            }

            return back()->with('success', $mensaje);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    // --- MÉTODOS PRIVADOS DE AYUDA ---

    private function procesarCSV($file)
    {
        $filas = [];
        $handle = fopen($file->getRealPath(), "r");
        
        if ($handle === FALSE) throw new \Exception('No se pudo abrir el archivo CSV.');

        $encabezados = fgetcsv($handle, 5000, ","); // Saltar encabezado
        
        while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
            $filas[] = $row;
        }

        fclose($handle);
        return $filas;
    }

    private function procesarExcelOpenSpout($file)
    {
        try {
            $extension = strtolower($file->getClientOriginalExtension());
            $filePath = $file->getRealPath();
            $filas = [];
            
            $reader = ($extension === 'xlsx') ? new \OpenSpout\Reader\XLSX\Reader() : new \OpenSpout\Reader\XLSX\Reader();
            $reader->open($filePath);
            
            foreach ($reader->getSheetIterator() as $sheet) {
                $isFirstRow = true;
                foreach ($sheet->getRowIterator() as $row) {
                    if ($isFirstRow) { $isFirstRow = false; continue; }
                    $filas[] = $row->toArray();
                }
                break; // Solo primera hoja
            }
            
            $reader->close();
            return $filas;
            
        } catch (\Exception $e) {
            throw new \Exception('Error al leer archivo Excel: ' . $e->getMessage());
        }
    }

    private function esFilaVacia($row)
    {
        if (!is_array($row)) return true;
        foreach ($row as $cell) {
            $cellValue = is_string($cell) ? trim($cell) : $cell;
            if (!empty($cellValue)) return false;
        }
        return true;
    }

    private function limpiarCeldaInteligente($celda, $indice)
    {
        if ($celda === null || $celda === '') return '';
        if (!is_string($celda)) return (string)$celda;

        $limpio = trim($celda);
        if (empty($limpio)) return '';

        $limpio = preg_replace('/[\x00-\x09\x0B\x0C\x0E-\x1F\x7F]/', '', $limpio);
        $caracteresPermitidos = 'a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ@.,;:+-_\/()°"%=*?$#!&¿¡ \t\n\r';
        $limpio = preg_replace("/[^{$caracteresPermitidos}]/u", '', $limpio);
        
        return trim($limpio);
    }

    private function extraerNumeroTolerante($valor)
    {
        if (empty($valor)) return 0;
        if (is_numeric($valor)) return floatval($valor);

        $valorStr = (string)$valor;
        $limpio = preg_replace('/[^\d,.-]/', '', $valorStr);
        
        if (empty($limpio)) return 0;

        $limpio = str_replace(',', '.', $limpio);
        return floatval($limpio);
    }
}