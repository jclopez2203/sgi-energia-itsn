<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeguimientoDesempeno;
use App\Services\LineaBaseEngine;
use Carbon\Carbon;

class SeguimientoController extends Controller
{
    protected $engine;

    public function __construct(LineaBaseEngine $engine)
    {
        $this->engine = $engine;
    }

    public function index(Request $request)
    {
        // 1. GESTIÓN INTELIGENTE DE AÑOS
        // Definir año actual y el solicitado
        $anioActualReal = date('Y') >= 2025 ? date('Y') : 2025;
        $anio = (int) $request->get('anio', $anioActualReal);

        // Obtener años existentes en BD
        $aniosEnBD = SeguimientoDesempeno::select('anio')->distinct()->pluck('anio')->toArray();
        
        // Calcular techo para el selector (Actual vs Registrado)
        $maxAnioRegistrado = $aniosEnBD ? max($aniosEnBD) : 2025;
        
        // Generar lista: Existentes + Actual + Siguiente (Auto-disponible)
        $listaBase = array_merge($aniosEnBD, [$anioActualReal, $anioActualReal + 1]);
        if (!in_array($anio, $listaBase)) $listaBase[] = $anio;
        $anios = array_unique($listaBase);
        rsort($anios);

        // 2. AUTO-INIT: Crear registros vacíos si el año no existe
        // Esto reemplaza la necesidad del botón manual "Crear Año"
        $existe = SeguimientoDesempeno::where('anio', $anio)->exists();
        if (!$existe) {
            for ($m = 1; $m <= 12; $m++) {
                SeguimientoDesempeno::create([
                    'anio' => $anio,
                    'mes' => $m,
                    'tipo_energia' => 'Energía Eléctrica',
                    'unidad' => 'kW',
                    'consumo_real' => 0,
                    'precio_unitario' => 0
                ]);
            }
            // Intentar sincronizar metas automáticamente al crear
            $this->sincronizarMetasAuto($anio);
        }

        // 3. OBTENER DATOS DEL AÑO
        $registros = SeguimientoDesempeno::where('anio', $anio)->orderBy('mes')->get();
        $porTipo = $registros->groupBy('tipo_energia');

        // 4. CÁLCULO DE KPIS Y GRÁFICAS (Corrección del error Undefined variable)
        // Usamos 'Energía Eléctrica' como principal para el dashboard
        $datosElectrica = $porTipo->get('Energía Eléctrica', collect([]));
        
        // Datos para la gráfica mini
        $chartData = [
            'labels' => $datosElectrica->pluck('mes_nombre'),
            'real' => $datosElectrica->pluck('consumo_real'),
            'meta' => $datosElectrica->pluck('lben_consumo'),
        ];

        // KPIs Totales para las tarjetas
        $kpis = [
            'consumo_real_total' => $datosElectrica->sum('consumo_real'),
            'consumo_meta_total' => $datosElectrica->sum('lben_consumo'),
            'costo_real_total' => $datosElectrica->sum('costo_real'),
            'costo_meta_total' => $datosElectrica->sum('lben_costo'),
        ];
        
        // Calcular diferencias y porcentajes
        $kpis['diff_consumo'] = $kpis['consumo_meta_total'] - $kpis['consumo_real_total'];
        $kpis['porcentaje_ahorro'] = $kpis['consumo_meta_total'] > 0 
            ? ($kpis['diff_consumo'] / $kpis['consumo_meta_total']) * 100 
            : 0;

        return view('admin.seguimiento.index', compact('registros', 'porTipo', 'anios', 'anio', 'chartData', 'kpis'));
    }

    // Método auxiliar para traer metas de Winter sin borrar datos manuales
    private function sincronizarMetasAuto($anio) {
        try {
            $params = $this->engine->optimizarConCpp();
            $winterResult = $this->engine->generarTablaWinter($params);
            
            $updateMeta = function($fechaStr, $valor) use ($anio) {
                $fecha = Carbon::parse($fechaStr);
                if ($fecha->year == $anio) {
                    SeguimientoDesempeno::where('anio', $anio)
                        ->where('mes', $fecha->month)
                        ->where('tipo_energia', 'Energía Eléctrica')
                        ->update(['lben_consumo' => $valor]);
                }
            };
            
            foreach ($winterResult['tabla'] as $row) $updateMeta($row['fecha'], $row['pronostico']);
            $futuros = $this->engine->pronosticarFuturo(12, $winterResult); // Proyectar futuro
            foreach ($futuros as $fut) $updateMeta($fut['fecha'], $fut['pronostico']);

        } catch (\Exception $e) {
            // Si falla (ej. no hay datos históricos suficientes), continuamos silenciosamente
        }
    }

    public function update(Request $request)
    {
        $data = $request->input('data');

        if ($data) {
            foreach ($data as $id => $values) {
                $registro = SeguimientoDesempeno::find($id);
                if ($registro) {
                    // Actualizar campos editables
                    if (isset($values['precio_unitario'])) $registro->precio_unitario = $values['precio_unitario'];
                    if (isset($values['consumo_real'])) $registro->consumo_real = $values['consumo_real'];
                    if (isset($values['lben_consumo'])) $registro->lben_consumo = $values['lben_consumo'];
                    
                    // Recalcular costos automáticamente
                    $registro->costo_real = $registro->consumo_real * $registro->precio_unitario;
                    $registro->lben_costo = $registro->lben_consumo * $registro->precio_unitario;

                    $registro->save();
                }
            }
        }

        return back()->with('success', 'Datos guardados y costos recalculados correctamente.');
    }
    
    // Método legacy para compatibilidad de rutas, aunque ya no se use el botón
    public function agregarAnio(Request $request)
    {
        return redirect()->route('seguimiento.index', ['anio' => $request->anio_nuevo]);
    }
}