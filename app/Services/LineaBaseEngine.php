<?php
// Path: app/Services/LineaBaseEngine.php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Exception;
use Carbon\Carbon;

class LineaBaseEngine
{
    private $factores_cache = null;
    private $regresion_cache = null;
    private $demanda_desestacionalizada_cache = null;

    // --- MÉTODOS AUXILIARES ---

    public function calcularDemandaDesestacionalizada()
    {
        if ($this->demanda_desestacionalizada_cache !== null) return $this->demanda_desestacionalizada_cache;

        $datos = DB::table('datos_historicos')
            ->orderBy('periodo')
            ->get(['periodo', 'demanda'])
            ->map(function($item) {
                return ['periodo' => $item->periodo, 'demanda' => (float)$item->demanda];
            })->toArray();

        $totalPeriodos = count($datos);
        $demandaDesestacionalizada = [];

        foreach ($datos as $index => $dato) {
            $periodo = $dato['periodo'];
            if ($index >= 6 && $index < ($totalPeriodos - 6)) {
                $d_t_minus_6 = $datos[$index - 6]['demanda'];
                $d_t_plus_6 = $datos[$index + 6]['demanda'];
                $suma_central = 0;
                for ($i = $index - 5; $i <= $index + 5; $i++) {
                    if (isset($datos[$i])) $suma_central += $datos[$i]['demanda'];
                }
                $demandaDesestacionalizada[$periodo] = ($d_t_minus_6 + $d_t_plus_6 + 2 * $suma_central) / 24;
            } else {
                $demandaDesestacionalizada[$periodo] = null;
            }
        }

        $this->demanda_desestacionalizada_cache = $demandaDesestacionalizada;
        return $demandaDesestacionalizada;
    }

    public function calcularRegresion()
    {
        if ($this->regresion_cache !== null) return $this->regresion_cache;

        $demandaDesest = $this->calcularDemandaDesestacionalizada();
        $periodos = DB::table('datos_historicos')->orderBy('periodo')->pluck('periodo');

        $n = 0; $sumX = 0; $sumY = 0; $sumXY = 0; $sumX2 = 0;

        foreach ($periodos as $periodo) {
            if (isset($demandaDesest[$periodo]) && $demandaDesest[$periodo] !== null) {
                $x = (float)$periodo;
                $y = $demandaDesest[$periodo];
                $sumX += $x; $sumY += $y; $sumXY += $x * $y; $sumX2 += $x * $x;
                $n++;
            }
        }

        if ($n < 2) {
            $datos = DB::table('datos_historicos')->orderBy('periodo')->get();
            $n = 0; $sumX = 0; $sumY = 0; $sumXY = 0; $sumX2 = 0;
            foreach ($datos as $row) {
                $x = (float)$row->periodo;
                $y = (float)$row->demanda;
                $sumX += $x; $sumY += $y; $sumXY += $x * $y; $sumX2 += $x * $x;
                $n++;
            }
        }

        if ($n == 0) return ['intercepto' => 0, 'pendiente' => 0, 'n' => 0];

        $pendiente = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $intercepto = ($sumY - $pendiente * $sumX) / $n;

        $this->regresion_cache = ['intercepto' => $intercepto, 'pendiente' => $pendiente, 'n' => $n];
        return $this->regresion_cache;
    }

    public function calcularFactoresEstacionales()
    {
        if ($this->factores_cache !== null) return $this->factores_cache;

        $datos = DB::table('datos_historicos')->orderBy('periodo')->get();
        $regresion = $this->calcularRegresion();

        if ($datos->count() < 13) return array_fill(1, 12, 1);

        $factores_individuales = [];
        foreach ($datos as $dato) {
            $demandaRegresion = $regresion['intercepto'] + $regresion['pendiente'] * $dato->periodo;
            $mes = Carbon::parse($dato->fecha)->month;
            if ($demandaRegresion != 0) $factores_individuales[$mes][] = $dato->demanda / $demandaRegresion;
        }

        $factores_promedio = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $factores_promedio[$mes] = (isset($factores_individuales[$mes]) && count($factores_individuales[$mes]) > 0) 
                ? array_sum($factores_individuales[$mes]) / count($factores_individuales[$mes]) 
                : 1;
        }
        $this->factores_cache = $factores_promedio;
        return $factores_promedio;
    }

    // --- TABLA ESTÁTICA ---

    public function generarTablaEstatico()
    {
        $coef = $this->calcularRegresion();
        $factores = $this->calcularFactoresEstacionales();
        $demandaDesest = $this->calcularDemandaDesestacionalizada();
        
        $datos = DB::table('datos_historicos')->orderBy('periodo')->get();
        
        $tabla = [];
        $sum_et_cuad = 0;
        $sum_abs_at = 0;
        $sum_error_pct = 0;
        $sum_et = 0;
        $contador = 0;
        
        foreach($datos as $row) {
            $contador++;
            $mes = Carbon::parse($row->fecha)->month;
            $demanda = (float)$row->demanda;
            $periodo = $row->periodo;
            
            $demanda_regresion = $coef['intercepto'] + $coef['pendiente'] * $periodo;
            $factor = $factores[$mes] ?? 1;
            $pronostico = $demanda_regresion * $factor;
            
            $et = $pronostico - $demanda;
            $abs_at = abs($et);
            $error_pct = ($demanda > 0) ? ($abs_at / $demanda) * 100 : 0;
            
            $sum_et += $et;
            $sum_et_cuad += $et * $et;
            $sum_abs_at += $abs_at;
            $sum_error_pct += $error_pct;
            
            $mse = $sum_et_cuad / $contador;
            $mad = $sum_abs_at / $contador;
            $mape = $sum_error_pct / $contador;
            $ts = $mad != 0 ? $sum_et / $mad : 0;
            
            $desviacion = sqrt($mse);
            
            $tabla[] = [
                'periodo' => $periodo,
                'fecha' => $row->fecha,
                'mes' => $mes,
                'demanda_real' => $demanda,
                'demanda_desest' => $demandaDesest[$periodo] ?? null,
                'demanda_regresion' => $demanda_regresion,
                'factor' => $factor,
                'pronostico' => $pronostico,
                'et' => $et,
                'mse' => $mse,
                'abs_at' => $abs_at,
                'mad' => $mad,
                'error_pct' => $error_pct,
                'mape' => $mape,
                'ts' => $ts,
                'lsc' => $pronostico + $desviacion * 1.645,
                'lic' => $pronostico - $desviacion * 1.645
            ];
        }
        
        return ['tabla' => $tabla, 'coeficientes' => $coef, 'factores' => $factores];
    }

    // --- OPTIMIZADOR C++ ---

    public function optimizarConCpp()
    {
        $datosHistoricos = DB::table('datos_historicos')
            ->select(DB::raw('demanda, MONTH(fecha) as mes'))
            ->orderBy('fecha')
            ->get()
            ->map(function($item){ return ['demanda' => (float)$item->demanda, 'mes' => $item->mes]; })
            ->toArray();

        if (empty($datosHistoricos)) throw new Exception("No hay datos históricos.");

        $coef = $this->calcularRegresion();
        $factores = $this->calcularFactoresEstacionales();
        
        $initParams = [
            'level' => $coef['intercepto'],
            'trend' => $coef['pendiente'],
            'factors' => $factores
        ];

        $archivoTemp = tempnam(sys_get_temp_dir(), 'winter_data_');
        $contenido = "init_level: " . ($initParams['level'] ?: 0) . "\n";
        $contenido .= "init_trend: " . ($initParams['trend'] ?: 0) . "\n";
        
        $factores_str = "";
        for ($m = 1; $m <= 12; $m++) {
            $factores_str .= ($initParams['factors'][$m] ?? 1.0) . " ";
        }
        $contenido .= "init_factors: " . trim($factores_str) . "\n";
        $contenido .= "data:\n";
        foreach ($datosHistoricos as $fila) {
            $contenido .= $fila['demanda'] . ' ' . $fila['mes'] . "\n";
        }
        file_put_contents($archivoTemp, $contenido);

        $rutaExe = storage_path('app/bin/optimizador_winter.exe');
        
        if (!file_exists($rutaExe)) {
             return ['alfa' => 0.5, 'beta' => 0.1, 'gama' => 0.3, 'mape' => 99];
        }

        $comando = '"' . $rutaExe . '" ' . escapeshellarg($archivoTemp) . ' 2>&1';
        $output = shell_exec($comando);
        unlink($archivoTemp);

        $lineas = explode("\n", trim($output));
        $resultLine = '';
        foreach (array_reverse($lineas) as $linea) {
            if (preg_match('/^[\d\.-]+\s+[\d\.-]+\s+[\d\.-]+\s+[\d\.-]+$/', trim($linea))) {
                $resultLine = trim($linea);
                break;
            }
        }

        if (empty($resultLine)) throw new Exception("Error output C++: " . $output);
        
        $partes = preg_split('/\s+/', $resultLine);
        return [
            'alfa' => (float)$partes[0],
            'beta' => (float)$partes[1],
            'gama' => (float)$partes[2],
            'mape' => (float)$partes[3]
        ];
    }

    // --- TABLA WINTER (CORREGIDO PARA USAR SIGMA FINAL) ---

    public function generarTablaWinter($params)
    {
        $alfa = $params['alfa'];
        $beta = $params['beta'];
        $gama = $params['gama'];

        $coef = $this->calcularRegresion();
        $factores = $this->calcularFactoresEstacionales();
        $nivel = $coef['intercepto'];
        $tendencia = $coef['pendiente'];
        
        $datos = DB::table('datos_historicos')->orderBy('periodo')->get();
        $tabla = [];
        
        $nivel_anterior = $nivel;
        $tendencia_anterior = $tendencia;
        
        $sum_et = 0;
        $sum_abs_at = 0;
        $sum_et_cuad = 0;
        $sum_error_pct = 0;
        $contador = 0;

        // FASE 1: Cálculo de pronósticos, parámetros de Winter y acumulación de errores
        foreach ($datos as $row) {
            $contador++;
            $mes = Carbon::parse($row->fecha)->month;
            $demanda = (float)$row->demanda;
            
            $factor_ant = $factores[$mes] ?? 1;
            if ($factor_ant == 0) $factor_ant = 1;

            $pronostico = ($nivel_anterior + $tendencia_anterior) * $factor_ant;
            $et = $demanda - $pronostico;

            $nivel_div = ($factor_ant != 0) ? ($demanda / $factor_ant) : $demanda;
            $nivel = $alfa * $nivel_div + (1 - $alfa) * ($nivel_anterior + $tendencia_anterior);
            
            $tendencia = $beta * ($nivel - $nivel_anterior) + (1 - $beta) * $tendencia_anterior;
            
            $factor_div = ($nivel != 0) ? ($demanda / $nivel) : $demanda;
            $factores[$mes] = $gama * $factor_div + (1 - $gama) * $factor_ant;

            // Acumulación de métricas
            $abs_at = abs($et);
            $sum_et += $et;
            $sum_et_cuad += ($et * $et);
            $sum_abs_at += $abs_at;
            
            // Calculamos métricas evolutivas (MAD, MAPE, TS) para mostrarlas si se desea
            $mad_acum = $sum_abs_at / $contador;
            $mape_inst = ($demanda > 0) ? ($abs_at / $demanda) * 100 : 0;
            $sum_error_pct += $mape_inst;
            $mape_acum = $sum_error_pct / $contador;
            
            $ts = $mad_acum != 0 ? $sum_et / $mad_acum : 0;

            // Guardamos los datos. Nota: No calculamos LSC/LIC ni MSE aquí todavía.
            $tabla[] = [
                'periodo' => $row->periodo,
                'fecha' => $row->fecha,
                'demanda_real' => $demanda,
                'pronostico' => $pronostico,
                'nivel' => $nivel,
                'tendencia' => $tendencia,
                'factor' => $factores[$mes],
                'et' => $et,
                'mape' => $mape_acum,
                'ts' => $ts,
                'mad' => $mad_acum,
                // 'mse' => se llenará con el global
                // 'lsc', 'lic' => se llenarán con el sigma global
            ];

            $nivel_anterior = $nivel;
            $tendencia_anterior = $tendencia;
        }

        // FASE 2: Cálculo del MSE Global y Sigma
        $mse_final = ($contador > 0) ? $sum_et_cuad / $contador : 0;
        $sigma = sqrt($mse_final); // Desviación Estándar Global del Modelo

        // FASE 3: Actualizar tabla con límites basados en Sigma Final
        foreach ($tabla as &$fila) {
            $fila['mse'] = $mse_final; // Ahora el MSE es constante (del modelo), no evolutivo
            $fila['lsc'] = $fila['pronostico'] + $sigma * 1.645;
            $fila['lic'] = $fila['pronostico'] - $sigma * 1.645;
        }
        unset($fila); // Romper referencia del foreach

        return ['tabla' => $tabla, 'factores_finales' => $factores, 'nivel_final' => $nivel, 'tendencia_final' => $tendencia];
    }
    
    public function pronosticarFuturo($meses, $winterState) {
        $nivel = $winterState['nivel_final'];
        $tendencia = $winterState['tendencia_final'];
        $factores = $winterState['factores_finales'];
        
        $ultimo = DB::table('datos_historicos')->orderByDesc('periodo')->first();
        $periodo_base = $ultimo ? $ultimo->periodo : 0;
        $fecha_base = $ultimo ? $ultimo->fecha : date('Y-m-d');
        
        $pronosticos = [];
        for ($i = 1; $i <= $meses; $i++) {
            $fecha = Carbon::parse($fecha_base)->addMonths($i);
            $mes = $fecha->month;
            $factor = $factores[$mes] ?? 1;
            
            $val = ($nivel + $tendencia * $i) * $factor;
            
            $pronosticos[] = [
                'periodo' => $periodo_base + $i,
                'fecha' => $fecha->format('Y-m-d'),
                'pronostico' => $val,
                'mes_nombre' => $fecha->format('M Y')
            ];
        }
        return $pronosticos;
    }
}