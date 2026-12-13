<?php
// Path: app/Http/Controllers/LineaBaseController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LineaBaseEngine;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LineaBaseController extends Controller
{
    protected $engine;

    public function __construct(LineaBaseEngine $engine)
    {
        $this->engine = $engine;
    }

    // --- MÉTODOS DE CÁLCULO Y VISUALIZACIÓN DE MODELOS (RESTAURADOS) ---

    public function modeloEstatico()
    {
        // Llamada completa al motor para obtener datos reales
        $resultados = $this->engine->generarTablaEstatico();
        $tabla = $resultados['tabla'];
        $regresion = $resultados['coeficientes'];
        
        return view('admin.linea_base.estatico', compact('tabla', 'regresion'));
    }

    public function modeloWinter()
    {
        try {
            // 1. Optimizar parámetros
            $params = $this->engine->optimizarConCpp();
            
            // 2. Generar tabla histórica completa
            $resultado = $this->engine->generarTablaWinter($params);
            $tabla = $resultado['tabla'];
            
            // 3. Generar pronósticos futuros (12 meses)
            $pronosticos = $this->engine->pronosticarFuturo(12, $resultado);

            return view('admin.linea_base.winter', compact('tabla', 'params', 'pronosticos'));

        } catch (\Exception $e) {
            return back()->with('error', 'Error en Winter: ' . $e->getMessage());
        }
    }

    public function analisisWinter()
    {
        try {
            // 1. Optimizar
            $params = $this->engine->optimizarConCpp();
            
            // 2. Generar Históricos
            $resultado = $this->engine->generarTablaWinter($params);
            
            // 3. Generar Futuros (para gráficas de proyección)
            $pronosticos = $this->engine->pronosticarFuturo(12, $resultado);

            return view('admin.linea_base.analisis', [
                'datos' => $resultado['tabla'],
                'params' => $params,
                'pronosticos' => $pronosticos,
                'winterState' => $resultado
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Error en Análisis: ' . $e->getMessage());
        }
    }

    // --- MÉTODOS DE GESTIÓN DE DATOS (NUEVOS) ---

    public function gestionDatos()
    {
        // 1. Estadísticas para las tarjetas superiores
        $stats = [
            'total' => DB::table('datos_historicos')->count(),
            'max_demanda' => DB::table('datos_historicos')->max('demanda'),
            'promedio' => DB::table('datos_historicos')->avg('demanda'),
            'ultima_fecha' => DB::table('datos_historicos')->max('fecha'),
        ];

        // 2. Históricos Paginados (para la lista izquierda)
        $historicos = DB::table('datos_historicos')->orderByDesc('periodo')->paginate(10);

        // 3. Datos Temporales (para ver qué hay en borrador)
        $temporales = DB::table('demanda_futura_temp')->orderBy('periodo')->get();

        // 4. Calcular la estructura de los próximos 12 meses para el formulario masivo
        $ultimaFecha = $stats['ultima_fecha'] ? Carbon::parse($stats['ultima_fecha']) : Carbon::now()->subMonth();
        $ultimoPeriodo = DB::table('datos_historicos')->max('periodo') ?? 0;

        $proximosMeses = [];
        for ($i = 1; $i <= 12; $i++) {
            $fecha = (clone $ultimaFecha)->addMonths($i);
            $periodo = $ultimoPeriodo + $i;
            
            // Buscar si ya existe dato en temporal para pre-llenar el input
            $existente = $temporales->firstWhere('periodo', $periodo);

            $proximosMeses[] = [
                'periodo' => $periodo,
                'fecha' => $fecha->format('Y-m-d'),
                'mes_nombre' => $fecha->format('F Y'),
                'valor_temp' => $existente ? $existente->demanda : null,
                'id_temp' => $existente ? $existente->id : null,
                'status' => $existente ? 'saved' : 'pending'
            ];
        }

        return view('admin.linea_base.datos', compact('stats', 'historicos', 'temporales', 'proximosMeses'));
    }

    public function guardarDato(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'demanda' => 'required|numeric|min:0'
        ]);

        $maxPeriodo = DB::table('datos_historicos')->max('periodo') ?? 0;
        
        DB::table('datos_historicos')->insert([
            'fecha' => $request->fecha,
            'demanda' => $request->demanda,
            'periodo' => $maxPeriodo + 1,
            'created_at' => now()
        ]);

        return back()->with('success', 'Registro histórico agregado correctamente.');
    }

    public function guardarTempMasivo(Request $request)
    {
        // Limpiamos tabla temporal anterior para sobreescribir con el nuevo estado del formulario
        DB::table('demanda_futura_temp')->truncate();

        $demandas = $request->input('demanda_futura', []);
        $fechas = $request->input('fecha_futura', []);
        $meses = $request->input('mes_futura', []);
        
        $count = 0;
        $ultimoPeriodoHist = DB::table('datos_historicos')->max('periodo') ?? 0;

        foreach ($demandas as $index => $valor) {
            // Validamos que venga un valor numérico
            if ($valor !== null && $valor !== '') {
                // El índice viene del loop 1..12 en la vista
                $periodo = $ultimoPeriodoHist + $index; 
                
                DB::table('demanda_futura_temp')->insert([
                    'periodo' => $periodo,
                    'fecha' => $fechas[$index] ?? null,
                    'demanda' => $valor,
                    'mes' => $meses[$index] ?? null,
                    'ingresado_en' => now()
                ]);
                $count++;
            }
        }

        return back()->with('success', "$count registros guardados en borrador temporal.");
    }

    public function confirmarTemp(Request $request)
    {
        $accion = $request->input('accion'); // 'limpiar' o 'mantener'
        
        $temporales = DB::table('demanda_futura_temp')->get();
        
        if ($temporales->isEmpty()) {
            return back()->with('error', 'No hay datos en borrador para confirmar.');
        }

        // Mover a históricos
        $insertados = 0;
        foreach ($temporales as $temp) {
            // Verificar duplicados por periodo para evitar errores de clave única
            $existe = DB::table('datos_historicos')->where('periodo', $temp->periodo)->exists();
            if (!$existe) {
                DB::table('datos_historicos')->insert([
                    'fecha' => $temp->fecha,
                    'demanda' => $temp->demanda,
                    'periodo' => $temp->periodo,
                    'created_at' => now()
                ]);
                $insertados++;
            }
        }

        if ($accion === 'limpiar') {
            DB::table('demanda_futura_temp')->truncate();
            $msg = "Se integraron $insertados registros exitosamente y se limpió el borrador.";
        } else {
            $msg = "Se integraron $insertados registros exitosamente. El borrador se mantuvo.";
        }

        return back()->with('success', $msg);
    }

    public function limpiarTemp()
    {
        DB::table('demanda_futura_temp')->truncate();
        return back()->with('success', 'Borrador temporal eliminado.');
    }

    public function eliminarTempItem($id)
    {
        DB::table('demanda_futura_temp')->where('id', $id)->delete();
        return back()->with('success', 'Item eliminado del borrador.');
    }
}