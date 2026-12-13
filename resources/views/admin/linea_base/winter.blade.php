<!-- Path: resources/views/admin/linea_base/winter.blade.php -->
@extends('layouts.admin')

@section('title', 'Modelo Winter Completo')

@section('content')

<style>
    /* Estilos para filtros y gráfica dinámica */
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
    /* Scrollbars sutiles */
    .chart-scroll-wrapper::-webkit-scrollbar { height: 8px; }
    .chart-scroll-wrapper::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
    .chart-scroll-wrapper::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
    .chart-scroll-wrapper::-webkit-scrollbar-thumb:hover { background: #b0b0b0; }

    /* Filtros */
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
        .no-print { display: none !important; }
        .chart-scroll-wrapper { overflow: visible !important; }
        .chart-area-lg { min-width: 100% !important; height: auto !important; }
    }
</style>

<div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
    <h1 class="h3 mb-0 text-gray-800">Modelo Holt-Winters (Análisis Completo)</h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-download fa-sm text-white-50"></i> Exportar PDF
    </a>
</div>

<!-- PANEL DE FILTROS INTERACTIVOS -->
<div class="card shadow mb-4 border-bottom-primary no-print filter-card">
    <div class="card-header py-3 bg-gray-100 d-flex justify-content-between align-items-center" style="cursor: pointer;" data-toggle="collapse" data-target="#collapseFilters">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-2"></i>Filtrar y Comparar Periodos</h6>
        <i class="fas fa-chevron-down text-gray-500"></i>
    </div>
    <div class="collapse show" id="collapseFilters">
        <div class="card-body">
            <div class="row">
                <!-- Rango de Fechas -->
                <div class="col-md-4 border-right">
                    <label class="font-weight-bold text-gray-700 small text-uppercase">Rango de Visualización</label>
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
                        <i class="fas fa-info-circle mr-1"></i> Útil para ver solo meses críticos (ej: Veranos) a lo largo de los años.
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

<!-- Tarjetas de Métricas (KPIs) -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Nivel (Alfa)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($params['alfa'], 4) }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-layer-group fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tendencia (Beta)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($params['beta'], 4) }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-chart-line fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Estacionalidad (Gamma)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($params['gama'], 4) }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-alt fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Precisión (MAPE)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($params['mape'], 2) }}%</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-bullseye fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico Principal Dinámico -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Gráfica de Control y Proyección</h6>
        <span class="badge badge-success px-2 py-1">Intervalo de Confianza: 90%</span>
    </div>
    <div class="card-body">
        <!-- Wrapper Scrollable -->
        <div class="chart-scroll-wrapper">
            <div class="chart-area-lg">
                <canvas id="winterChart"></canvas>
            </div>
        </div>
        <div class="mt-2 text-center small text-gray-500">
            La zona sombreada verde representa los límites de control. Si la demanda real (azul) sale de esta zona, es una anomalía.
        </div>
    </div>
</div>

<!-- Tabla Detallada con Scroll -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabla de Datos Históricos y Pronósticos Futuros</h6>
    </div>
    <div class="card-body p-0"> 
        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
            <table class="table table-bordered table-striped table-hover mb-0" id="dataTable" width="100%" cellspacing="0" style="font-size: 0.8rem; text-align: center;">
                <thead class="thead-dark" style="position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th style="background-color: #4e73df; border-color: #4e73df;">Per.</th>
                        <th style="background-color: #4e73df; border-color: #4e73df;">Fecha</th>
                        <th style="background-color: #4e73df; border-color: #4e73df;">Demanda Real</th>
                        <th style="background-color: #1cc88a; border-color: #1cc88a;">Nivel (Lt)</th>
                        <th style="background-color: #1cc88a; border-color: #1cc88a;">Tendencia (Tt)</th>
                        <th style="background-color: #1cc88a; border-color: #1cc88a;">Factor (St)</th>
                        <th style="background-color: #f6c23e; border-color: #f6c23e; color: #fff;">Pronóstico</th>
                        <th>Error</th>
                        <th>MAPE %</th>
                        <th>TS (Tracking)</th>
                        <th style="background-color: #36b9cc; border-color: #36b9cc; color: #fff;">LSC</th>
                        <th style="background-color: #36b9cc; border-color: #36b9cc; color: #fff;">LIC</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Datos Históricos -->
                    @foreach($tabla as $row)
                    <tr>
                        <td>{{ $row['periodo'] }}</td>
                        <td class="font-weight-bold text-gray-700">{{ \Carbon\Carbon::parse($row['fecha'])->format('M Y') }}</td>
                        <td class="font-weight-bold">{{ number_format($row['demanda_real'], 0) }}</td>
                        <td class="text-gray-600">{{ number_format($row['nivel'], 0) }}</td>
                        <td class="text-gray-600">{{ number_format($row['tendencia'], 2) }}</td>
                        <td class="text-gray-600">{{ number_format($row['factor'], 3) }}</td>
                        <td class="font-weight-bold text-warning" style="font-size: 0.9rem;">{{ number_format($row['pronostico'], 0) }}</td>
                        <td class="{{ $row['et'] < 0 ? 'text-danger' : 'text-success' }} font-weight-bold">
                            {{ number_format($row['et'], 0) }}
                        </td>
                        <td>{{ number_format($row['mape'], 2) }}%</td>
                        <td class="{{ abs($row['ts']) > 4 ? 'text-danger font-weight-bold' : '' }}">
                            {{ number_format($row['ts'], 2) }}
                        </td>
                        <td class="text-xs">{{ number_format($row['lsc'], 0) }}</td>
                        <td class="text-xs">{{ number_format($row['lic'], 0) }}</td>
                    </tr>
                    @endforeach

                    <!-- Separador Futuro -->
                    <tr style="background-color: #f8f9fc; border-top: 2px solid #4e73df;">
                        <td colspan="12" class="font-weight-bold text-primary py-2">PRONÓSTICOS FUTUROS</td>
                    </tr>

                    <!-- Datos Futuros -->
                    @php
                        $ultimoHist = end($tabla);
                        $sigma = ($ultimoHist['lsc'] - $ultimoHist['pronostico']) / 1.645;
                    @endphp

                    @foreach($pronosticos as $fut)
                    @php
                        $futLsc = $fut['pronostico'] + ($sigma * 1.645);
                        $futLic = $fut['pronostico'] - ($sigma * 1.645);
                    @endphp
                    <tr style="background-color: #fff3cd;">
                        <td class="font-weight-bold">{{ $fut['periodo'] }}</td>
                        <td class="font-weight-bold text-gray-800">{{ \Carbon\Carbon::parse($fut['fecha'])->format('M Y') }}</td>
                        <td class="text-gray-400 font-italic">-</td>
                        <td class="text-gray-400">-</td>
                        <td class="text-gray-400">-</td>
                        <td class="text-gray-400">-</td>
                        <td class="font-weight-bold text-danger" style="font-size: 1rem;">{{ number_format($fut['pronostico'], 0) }}</td>
                        <td class="text-gray-400">-</td>
                        <td class="text-gray-400">-</td>
                        <td class="text-gray-400">-</td>
                        <td class="font-weight-bold text-success">{{ number_format($futLsc, 0) }}</td>
                        <td class="font-weight-bold text-success">{{ number_format($futLic, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<script>
    Chart.defaults.global.defaultFontFamily = 'Nunito';
    Chart.defaults.global.defaultFontColor = '#858796';

    @php
        // 1. Preparar Datos (Igual que antes, pero estructurados para JS)
        $fechas = array_column($tabla, 'fecha');
        $real = array_column($tabla, 'demanda_real');
        $pron = array_column($tabla, 'pronostico');
        $lsc = array_column($tabla, 'lsc');
        $lic = array_column($tabla, 'lic');

        // Datos Futuros
        $fechasFut = array_column($pronosticos, 'fecha');
        $pronFut = array_column($pronosticos, 'pronostico');
        
        $lscFut = []; $licFut = [];
        foreach($pronFut as $val) {
            $lscFut[] = $val + ($sigma * 1.645);
            $licFut[] = $val - ($sigma * 1.645);
        }

        // Fusionar Todo
        $allLabelsRaw = array_merge($fechas, $fechasFut); // RAW YYYY-MM-DD
        $allLabelsFmt = array_map(function($f){ return date('M y', strtotime($f)); }, $allLabelsRaw);
        
        $allReal = array_merge($real, array_fill(0, count($pronosticos), null));
        $allPron = array_merge($pron, $pronFut);
        $allLsc = array_merge($lsc, $lscFut);
        $allLic = array_merge($lic, $licFut);
    @endphp

    // Datos INMUTABLES completos
    const originalData = {
        rawDates: @json($allLabelsRaw),
        labels: @json($allLabelsFmt),
        real: @json($allReal),
        forecast: @json($allPron),
        lsc: @json($allLsc),
        lic: @json($allLic)
    };

    var winterChartInstance = null;

    document.addEventListener("DOMContentLoaded", function() {
        initChart(originalData);

        // Pre-llenar inputs de fecha
        if(originalData.rawDates.length > 0) {
            document.getElementById('filterStart').value = originalData.rawDates[0];
            document.getElementById('filterEnd').value = originalData.rawDates[originalData.rawDates.length - 1];
        }
    });

    function initChart(data) {
        var ctx = document.getElementById("winterChart");
        
        if(winterChartInstance) winterChartInstance.destroy();

        winterChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: "LSC (Límite Superior)",
                        data: data.lsc,
                        borderColor: "rgba(28, 200, 138, 0.5)",
                        backgroundColor: "rgba(28, 200, 138, 0.1)",
                        pointRadius: 0,
                        borderWidth: 1,
                        borderDash: [5, 5],
                        fill: false
                    },
                    {
                        label: "LIC (Límite Inferior)",
                        data: data.lic,
                        borderColor: "rgba(28, 200, 138, 0.5)",
                        backgroundColor: "rgba(28, 200, 138, 0.2)",
                        pointRadius: 0,
                        borderWidth: 1,
                        borderDash: [5, 5],
                        fill: '-1'
                    },
                    {
                        label: "Demanda Real",
                        data: data.real,
                        lineTension: 0.3,
                        borderColor: "#4e73df",
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: "#4e73df",
                        pointBorderColor: "#fff",
                        borderWidth: 2,
                        fill: false
                    },
                    {
                        label: "Pronóstico Winter",
                        data: data.forecast,
                        lineTension: 0.3,
                        borderColor: "#fd7e14",
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: "#fd7e14",
                        borderWidth: 2,
                        fill: false
                    }
                ],
            },
            options: {
                maintainAspectRatio: false,
                layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
                scales: {
                    xAxes: [{ 
                        gridLines: { display: false, drawBorder: false },
                        ticks: { maxTicksLimit: 12 }
                    }],
                    yAxes: [{ 
                        gridLines: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2] },
                        ticks: { padding: 10 }
                    }],
                },
                legend: { 
                    display: true,
                    position: 'top',
                    labels: { usePointStyle: true, padding: 20 }
                },
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#858796",
                    titleFontColor: '#6e707e',
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: true,
                    intersect: false,
                    mode: 'index',
                    caretPadding: 10,
                    callbacks: {
                        label: function(tooltipItem, chart) {
                            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                            return datasetLabel + ': ' + number_format(tooltipItem.yLabel);
                        }
                    }
                }
            }
        });
    }

    // --- LÓGICA DE FILTRADO ---
    function applyFilters() {
        const startDate = document.getElementById('filterStart').value;
        const endDate = document.getElementById('filterEnd').value;
        const checkboxes = document.querySelectorAll('.month-check-input:checked');
        const selectedMonths = Array.from(checkboxes).map(cb => parseInt(cb.value));

        let filtered = { labels: [], real: [], forecast: [], lsc: [], lic: [] };

        originalData.rawDates.forEach((dateStr, index) => {
            let parts = dateStr.split('-');
            let month = parseInt(parts[1]); 
            
            let inRange = true;
            if(startDate && dateStr < startDate) inRange = false;
            if(endDate && dateStr > endDate) inRange = false;

            let inMonth = selectedMonths.includes(month);

            if(inRange && inMonth) {
                filtered.labels.push(originalData.labels[index]);
                filtered.real.push(originalData.real[index]);
                filtered.forecast.push(originalData.forecast[index]);
                filtered.lsc.push(originalData.lsc[index]);
                filtered.lic.push(originalData.lic[index]);
            }
        });

        initChart(filtered);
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
        }
        selectAllMonths(true);
    }

    function number_format(number, decimals, dec_point, thousands_sep) {
        // (Tu función helper existente para formatear números)
        number = (number + '').replace(',', '').replace(' ', '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function(n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
</script>
@endpush