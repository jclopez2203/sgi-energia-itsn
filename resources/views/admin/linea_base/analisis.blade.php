<!-- Path: resources/views/admin/linea_base/analisis.blade.php -->
@extends('layouts.admin')

@section('title', 'Análisis Diagnóstico Winter')

@section('content')

<style>
    .chart-area-lg {
        height: 500px; 
        position: relative;
        min-width: 800px; 
    }
    .chart-scroll-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 10px;
    }
    .chart-scroll-wrapper::-webkit-scrollbar { height: 8px; }
    .chart-scroll-wrapper::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .chart-scroll-wrapper::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
    .chart-scroll-wrapper::-webkit-scrollbar-thumb:hover { background: #b0b0b0; }

    .mobile-scroll-hint {
        display: none;
        font-size: 0.8rem;
        color: #858796;
        text-align: center;
        margin-bottom: 0.5rem;
        animation: pulse 2s infinite;
    }
    @media (max-width: 768px) { .mobile-scroll-hint { display: block; } }
    @keyframes pulse { 0% { opacity: 0.6; } 50% { opacity: 1; } 100% { opacity: 0.6; } }

    /* Estilos para los filtros */
    .filter-card { transition: all 0.3s ease; }
    .month-check-label { cursor: pointer; user-select: none; font-size: 0.85rem; }
    .month-check-input { display: none; }
    .month-badge { 
        display: inline-block; 
        padding: 5px 10px; 
        border-radius: 20px; 
        border: 1px solid #d1d3e2; 
        color: #858796; 
        background: #fff;
        margin: 2px;
        transition: all 0.2s;
    }
    .month-check-input:checked + .month-badge {
        background-color: #4e73df;
        color: white;
        border-color: #4e73df;
        box-shadow: 0 2px 5px rgba(78, 115, 223, 0.3);
    }

    @media print {
        body * { visibility: hidden; }
        #wrapper, .sidebar, .topbar, .scroll-to-top, .btn, .no-print { display: none !important; }
        .print-section, .print-section * { visibility: visible; }
        .print-section { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 0; }
        .page-break { page-break-after: always; display: block; min-height: 95vh; padding-top: 20px; page-break-inside: avoid; }
        canvas { max-height: 60vh !important; width: 100% !important; }
        .card { border: none !important; box-shadow: none !important; }
        .chart-area-lg { min-width: 100% !important; height: auto !important; }
        .chart-scroll-wrapper { overflow: visible !important; }
    }
</style>

<!-- Encabezado -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
    <h1 class="h3 mb-0 text-gray-800">Diagnóstico del Modelo Winter</h1>
</div>

@php
    $tieneDatos = !empty($datos) && count($datos) > 0;
    // Cálculos iniciales para KPIs (se mantienen estáticos basados en el total histórico)
    $mape = 0; $ts = 0; $pctControl = 0; $estado = 'Sin Datos'; $colorEstado = 'secondary';
    
    if ($tieneDatos) {
        $ultimo = end($datos); 
        reset($datos); 
        $mape = $ultimo['mape'] ?? 0;
        $ts = $ultimo['ts'] ?? 0;
        $fueraControl = 0;
        foreach($datos as $d) {
            $real = $d['demanda_real'] ?? 0;
            $lsc = $d['lsc'] ?? 0;
            $lic = $d['lic'] ?? 0;
            if($real > $lsc || $real < $lic) $fueraControl++;
        }
        $totalPuntos = count($datos);
        $pctControl = $totalPuntos > 0 ? (1 - ($fueraControl / $totalPuntos)) * 100 : 0;
        
        $estado = 'Estable'; $colorEstado = 'success';
        if($mape > 20) { $estado = 'Revisar'; $colorEstado = 'warning'; }
        if(abs($ts) > 4) { $estado = 'Sesgado'; $colorEstado = 'danger'; }
    }
@endphp

@if(!$tieneDatos)
    <div class="alert alert-warning border-left-warning shadow-sm" role="alert">
        <h4 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Datos Insuficientes</h4>
        <p>No hay suficientes datos históricos para generar el análisis diagnóstico.</p>
    </div>
@else

    <!-- PANEL DE FILTROS INTERACTIVOS -->
    <div class="card shadow mb-4 border-bottom-primary no-print filter-card">
        <div class="card-header py-3 bg-gray-100 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-toggle="collapse" data-target="#collapseFilters">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-2"></i>Herramientas de Análisis (Filtrar y Comparar)</h6>
            <i class="fas fa-chevron-down text-gray-500"></i>
        </div>
        <div class="collapse show" id="collapseFilters">
            <div class="card-body">
                <div class="row">
                    <!-- Rango de Fechas -->
                    <div class="col-md-4 border-right">
                        <label class="font-weight-bold text-gray-700 small text-uppercase">Rango de Periodos</label>
                        <div class="form-group mb-2">
                            <label class="small text-muted">Desde:</label>
                            <input type="date" id="filterStart" class="form-control form-control-sm" onchange="applyFilters()">
                        </div>
                        <div class="form-group mb-0">
                            <label class="small text-muted">Hasta:</label>
                            <input type="date" id="filterEnd" class="form-control form-control-sm" onchange="applyFilters()">
                        </div>
                    </div>

                    <!-- Comparación de Meses -->
                    <div class="col-md-8 pl-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold text-gray-700 small text-uppercase mb-0">Comparar Meses Específicos</label>
                            <div>
                                <button class="btn btn-xs btn-outline-primary" onclick="selectAllMonths(true)">Todos</button>
                                <button class="btn btn-xs btn-outline-secondary" onclick="selectAllMonths(false)">Ninguno</button>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap" id="monthSelector">
                            @php $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']; @endphp
                            @foreach($meses as $key => $mes)
                            <label class="month-check-label">
                                <input type="checkbox" class="month-check-input" value="{{ $key + 1 }}" checked onchange="applyFilters()">
                                <span class="month-badge">{{ $mes }}</span>
                            </label>
                            @endforeach
                        </div>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i> Desmarca meses para comparar estacionalidad (ej: solo Enero vs Julio).
                        </small>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 text-right">
                        <button class="btn btn-sm btn-secondary" onclick="resetFilters()">
                            <i class="fas fa-undo mr-1"></i> Restablecer Todo
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="print-section">
        <!-- KPIs Completos (Restaurados) -->
        <div class="row mb-4 no-print">
            <!-- Precisión MAPE -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Precisión (MAPE)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($mape, 2) }}%</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-bullseye fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estabilidad TS -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-{{ abs($ts) < 4 ? 'success' : 'danger' }} shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Señal de Rastreo (TS)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($ts, 2) }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-wave-square fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Control -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Puntos bajo Control</div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ number_format($pctControl, 1) }}%</div>
                                    </div>
                                    <div class="col">
                                        <div class="progress progress-sm mr-2">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $pctControl }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto"><i class="fas fa-clipboard-check fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estado -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-{{ $colorEstado }} shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-{{ $colorEstado }} text-uppercase mb-1">Estado del Modelo</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $estado }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-heartbeat fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PÁGINA 1: Componentes + Interpretación -->
        <div class="row page-break">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">1. Descomposición de Componentes</h6>
                        <button class="btn btn-sm btn-light no-print" onclick="openModal('chartComponentes', 'Descomposición')">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="chart-scroll-wrapper">
                            <div class="chart-area-lg">
                                <canvas id="chartComponentes"></canvas>
                            </div>
                        </div>
                        
                        <!-- INTERPRETACIÓN RESTAURADA -->
                        <div class="mt-4 p-4 bg-gray-100 rounded border-left-primary">
                            <h5 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-layer-group mr-2"></i>Interpretación</h5>
                            <p class="text-gray-700" style="font-size: 1.1rem;">
                                Esta gráfica es fundamental porque separa la demanda en sus tres "fuerzas" principales:
                            </p>
                            <ul class="text-gray-700">
                                <li><strong>Nivel (Azul):</strong> Representa el promedio base de la demanda en el tiempo.</li>
                                <li><strong>Tendencia (Verde):</strong> Indica si el consumo está subiendo o bajando a largo plazo. Una pendiente positiva sugiere crecimiento en la necesidad energética.</li>
                                <li><strong>Estacionalidad (Amarillo):</strong> Muestra los patrones cíclicos. Los picos repetitivos indican meses donde históricamente el consumo se dispara.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PÁGINA 2: TS + Interpretación -->
        <div class="row page-break">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">2. Señal de Rastreo (TS)</h6>
                        <button class="btn btn-sm btn-light no-print" onclick="openModal('chartTS', 'Señal de Rastreo')">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="chart-scroll-wrapper">
                            <div class="chart-area-lg">
                                <canvas id="chartTS"></canvas>
                            </div>
                        </div>

                        <!-- INTERPRETACIÓN RESTAURADA -->
                        <div class="mt-4 p-4 bg-gray-100 rounded border-left-info">
                            <h5 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-balance-scale mr-2"></i>Interpretación</h5>
                            <p class="text-gray-700" style="font-size: 1.1rem;">
                                El <strong>TS</strong> funciona como una brújula de calibración:
                            </p>
                            <ul class="text-gray-700">
                                <li><strong>Zona Segura (+/- 4):</strong> Si la línea azul se mantiene dentro de las líneas rojas punteadas, el modelo es imparcial y saludable.</li>
                                <li><strong>Fuera de Límites:</strong> Si la línea cruza los límites, indica sesgo. Un valor positivo alto significa que la demanda real es consistentemente mayor que lo pronosticado (subestimación), y viceversa.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PÁGINA 3: Errores + Interpretación -->
        <div class="row page-break">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">3. Anomalías y Residuos</h6>
                        <button class="btn btn-sm btn-light no-print" onclick="openModal('chartErrores', 'Anomalías')">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="chart-scroll-wrapper">
                            <div class="chart-area-lg">
                                <canvas id="chartErrores"></canvas>
                            </div>
                        </div>

                        <!-- INTERPRETACIÓN RESTAURADA -->
                        <div class="mt-4 p-4 bg-gray-100 rounded border-left-danger">
                            <h5 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-exclamation-circle mr-2"></i>Interpretación</h5>
                            <p class="text-gray-700" style="font-size: 1.1rem;">
                                Esta gráfica es un detector de eventos extraños:
                            </p>
                            <ul class="text-gray-700">
                                <li>Muestra la diferencia exacta entre lo que pasó y lo que el modelo predijo.</li>
                                <li>Las líneas rojas marcan el límite de <strong>2 desviaciones estándar</strong>.</li>
                                <li>Cualquier punto que salga de estas bandas representa un evento anómalo (paro de planta, clima extremo, error de medición) que el modelo no pudo prever.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PÁGINA 4: MAPE + Interpretación -->
        <div class="row page-break">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">4. Evolución del Error (MAPE)</h6>
                        <button class="btn btn-sm btn-light no-print" onclick="openModal('chartMape', 'Evolución MAPE')">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="chart-scroll-wrapper">
                            <div class="chart-area-lg">
                                <canvas id="chartMape"></canvas>
                            </div>
                        </div>

                        <!-- INTERPRETACIÓN RESTAURADA -->
                        <div class="mt-4 p-4 bg-gray-100 rounded border-left-warning">
                            <h5 class="font-weight-bold text-gray-800 mb-3"><i class="fas fa-graduation-cap mr-2"></i>Interpretación</h5>
                            <p class="text-gray-700" style="font-size: 1.1rem;">
                                Muestra qué tan rápido "aprende" el modelo:
                            </p>
                            <ul class="text-gray-700">
                                <li>Una curva descendente indica que el modelo se está volviendo más preciso conforme recibe más datos.</li>
                                <li>Si la línea es plana y baja, el modelo es estable.</li>
                                <li>Saltos repentinos hacia arriba indican cambios estructurales drásticos en el consumo que desestabilizaron temporalmente al modelo.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endif

<!-- Modal para Gráficas -->
<div class="modal fade" id="chartModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gray-100">
                <h5 class="modal-title font-weight-bold text-primary" id="chartModalTitle">Visualización</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body bg-white text-center">
                <img id="modalChartImage" src="" class="img-fluid" style="max-height: 70vh;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@if($tieneDatos)
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>

    <script>
        Chart.defaults.global.defaultFontFamily = 'Nunito';
        Chart.defaults.global.defaultFontColor = '#858796';

        // 1. ALMACENAMIENTO DE DATOS ORIGINALES (INMUTABLES)
        @php
            $rawDates = array_column($datos, 'fecha');
            $labels = array_map(function($f){ return date('M y', strtotime($f)); }, array_column($datos, 'fecha'));
            $nivel = array_column($datos, 'nivel');
            $tendencia = array_column($datos, 'tendencia');
            $factor = array_column($datos, 'factor');
            $ts = array_column($datos, 'ts');
            $et = array_column($datos, 'et');
            $mape = array_column($datos, 'mape');
            
            $mse_final = isset(end($datos)['mse']) ? end($datos)['mse'] : 0;
            $sigma = sqrt($mse_final);
            $lsc_val = $sigma * 2;
            $lic_val = -$sigma * 2;
        @endphp

        const originalData = {
            rawDates: @json($rawDates),
            labels: @json($labels),
            nivel: @json($nivel),
            tendencia: @json($tendencia),
            factor: @json($factor),
            ts: @json($ts),
            et: @json($et),
            mape: @json($mape),
            lsc: {{ $lsc_val }},
            lic: {{ $lic_val }}
        };

        var chartInstances = {};

        // Inicializar Gráficas con todos los datos
        document.addEventListener("DOMContentLoaded", function() {
            initCharts(originalData);
            
            // Establecer fechas iniciales en los inputs (Min y Max)
            if(originalData.rawDates.length > 0) {
                document.getElementById('filterStart').value = originalData.rawDates[0];
                document.getElementById('filterEnd').value = originalData.rawDates[originalData.rawDates.length - 1];
            }
        });

        function initCharts(data) {
            // Arrays de límites constantes para TS y Errores
            let limitTSPos = Array(data.labels.length).fill(4);
            let limitTSNeg = Array(data.labels.length).fill(-4);
            let limitErrPos = Array(data.labels.length).fill(originalData.lsc);
            let limitErrNeg = Array(data.labels.length).fill(originalData.lic);

            // Chart 1: Componentes
            var ctx1 = document.getElementById("chartComponentes");
            if(chartInstances['chartComponentes']) chartInstances['chartComponentes'].destroy();
            chartInstances['chartComponentes'] = new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        { label: 'Nivel', yAxisID: 'A', data: data.nivel, borderColor: '#4e73df', fill: false, borderWidth: 2, pointRadius: 2 },
                        { label: 'Tendencia', yAxisID: 'B', data: data.tendencia, borderColor: '#1cc88a', fill: false, borderWidth: 2, pointRadius: 2 },
                        { label: 'Estacionalidad', yAxisID: 'C', data: data.factor, borderColor: '#f6c23e', borderDash: [5, 5], fill: false, borderWidth: 2, pointRadius: 1 }
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        xAxes: [{ gridLines: { display: false } }],
                        yAxes: [
                            { id: 'A', type: 'linear', position: 'left', gridLines: { display: false }, scaleLabel: { display: true, labelString: 'Nivel' } },
                            { id: 'B', type: 'linear', position: 'left', gridLines: { display: false }, scaleLabel: { display: true, labelString: 'Tendencia' } },
                            { id: 'C', type: 'linear', position: 'right', gridLines: { color: "rgba(0,0,0,0.05)" }, scaleLabel: { display: true, labelString: 'Factor' } }
                        ]
                    },
                    tooltips: { mode: 'index', intersect: false }
                }
            });

            // Chart 2: TS
            var ctx2 = document.getElementById("chartTS");
            if(chartInstances['chartTS']) chartInstances['chartTS'].destroy();
            chartInstances['chartTS'] = new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        { label: 'Tracking Signal', data: data.ts, borderColor: '#36b9cc', backgroundColor: 'rgba(54, 185, 204, 0.1)', pointRadius: 3, borderWidth: 2 },
                        { label: '+4', data: limitTSPos, borderColor: '#e74a3b', borderDash: [5, 5], pointRadius: 0, fill: false },
                        { label: '-4', data: limitTSNeg, borderColor: '#e74a3b', borderDash: [5, 5], pointRadius: 0, fill: false }
                    ]
                },
                options: { maintainAspectRatio: false }
            });

            // Chart 3: Errores
            var ctx3 = document.getElementById("chartErrores");
            if(chartInstances['chartErrores']) chartInstances['chartErrores'].destroy();
            chartInstances['chartErrores'] = new Chart(ctx3, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        { label: 'Error (Et)', data: data.et, borderColor: '#858796', backgroundColor: 'rgba(133, 135, 150, 0.1)', pointRadius: 3, borderWidth: 2 },
                        { label: '+2σ', data: limitErrPos, borderColor: '#e74a3b', borderWidth: 1, pointRadius: 0, fill: false, borderDash: [5,5] },
                        { label: '-2σ', data: limitErrNeg, borderColor: '#e74a3b', borderWidth: 1, pointRadius: 0, fill: '-1', borderDash: [5,5] }
                    ]
                },
                options: { maintainAspectRatio: false }
            });

            // Chart 4: MAPE
            var ctx4 = document.getElementById("chartMape");
            if(chartInstances['chartMape']) chartInstances['chartMape'].destroy();
            chartInstances['chartMape'] = new Chart(ctx4, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{ label: 'MAPE Acumulado (%)', data: data.mape, borderColor: '#4e73df', backgroundColor: 'rgba(78, 115, 223, 0.05)', pointRadius: 2, borderWidth: 3 }]
                },
                options: { maintainAspectRatio: false, scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
            });
        }

        // LÓGICA DE FILTRADO
        function applyFilters() {
            const startDate = document.getElementById('filterStart').value;
            const endDate = document.getElementById('filterEnd').value;
            
            const checkboxes = document.querySelectorAll('.month-check-input:checked');
            const selectedMonths = Array.from(checkboxes).map(cb => parseInt(cb.value));

            let filtered = {
                labels: [], nivel: [], tendencia: [], factor: [], ts: [], et: [], mape: []
            };

            originalData.rawDates.forEach((dateStr, index) => {
                let parts = dateStr.split('-');
                let month = parseInt(parts[1]); 
                
                let inRange = true;
                if(startDate && dateStr < startDate) inRange = false;
                if(endDate && dateStr > endDate) inRange = false;

                let inMonth = selectedMonths.includes(month);

                if(inRange && inMonth) {
                    filtered.labels.push(originalData.labels[index]);
                    filtered.nivel.push(originalData.nivel[index]);
                    filtered.tendencia.push(originalData.tendencia[index]);
                    filtered.factor.push(originalData.factor[index]);
                    filtered.ts.push(originalData.ts[index]);
                    filtered.et.push(originalData.et[index]);
                    filtered.mape.push(originalData.mape[index]);
                }
            });

            initCharts(filtered);
        }

        function selectAllMonths(select) {
            const checkboxes = document.querySelectorAll('.month-check-input');
            checkboxes.forEach(cb => cb.checked = select);
            applyFilters();
        }

        function resetFilters() {
            if(originalData.rawDates.length > 0) {
                document.getElementById('filterStart').value = originalData.rawDates[0];
                document.getElementById('filterEnd').value = originalData.rawDates[originalData.rawDates.length - 1];
            } else {
                document.getElementById('filterStart').value = '';
                document.getElementById('filterEnd').value = '';
            }
            selectAllMonths(true);
        }

        function openModal(chartId, title) {
            var chart = chartInstances[chartId];
            if(chart) {
                var imgUrl = chart.toBase64Image();
                document.getElementById('modalChartImage').src = imgUrl;
                document.getElementById('chartModalTitle').innerText = title;
                $('#chartModal').modal('show');
            }
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modalElement = document.getElementById('chartModal');
            if(modalElement) document.body.appendChild(modalElement);
        });
    </script>
    @endpush
@endif

@endsection