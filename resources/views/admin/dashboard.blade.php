<!-- Path: resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Dashboard Principal')

@section('content')

    <!-- Encabezado -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-900 font-weight-bold">Dashboard Principal</h1>
        <div class="d-flex">
            @if(isset($anio))
                <span class="badge badge-primary px-3 py-2 mr-2" style="font-size: 0.9rem;">
                    Año Metas: {{ $anio }}
                </span>
            @endif
            <a href="{{ route('linea_base.winter') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-chart-line fa-sm text-white-50"></i> Línea Base Detallada
            </a>
        </div>
    </div>

    <!-- Mensaje de Error si existe -->
    @if(isset($error) && $error)
        <div class="alert alert-danger shadow-sm border-left-danger">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se pudo cargar el modelo: {{ $error }}
        </div>
    @endif

    <!-- Tabs Principales -->
    <ul class="nav nav-tabs mb-4" id="mainTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="grafica-tab" data-toggle="tab" href="#grafica" role="tab">
                <i class="fas fa-chart-area mr-1"></i> Gráfica de Control
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="meta-tab" data-toggle="tab" href="#meta" role="tab">
                <i class="fas fa-bullseye mr-1"></i> Metas y Acciones
            </a>
        </li>
    </ul>

    <div class="tab-content">
        
        <!-- ========================================================================================== -->
        <!-- TAB 1: GRÁFICA DE CONTROL (LÍNEA BASE) - MANTENIDA IGUAL -->
        <!-- ========================================================================================== -->
        <div class="tab-pane fade" id="grafica">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Línea Base Energética (Proyección Winter)</h6>
                    @if(!empty($tabla))
                        <span class="badge badge-success px-2">Datos Actualizados</span>
                    @endif
                </div>
                <div class="card-body">
                    @if(empty($tabla))
                        <div class="text-center py-5 text-gray-500">
                            <i class="fas fa-chart-bar fa-3x mb-3"></i><br>
                            Sin datos históricos suficientes o no cargados.
                        </div>
                    @else
                        <div class="chart-area" style="height: 450px;">
                            <canvas id="mainDashboardChart"></canvas>
                        </div>
                        <div class="mt-3 small text-center text-gray-500">
                            <i class="fas fa-info-circle"></i> La zona verde indica los límites de control.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ========================================================================================== -->
        <!-- TAB 2: METAS (NUEVO CONTENIDO) -->
        <!-- ========================================================================================== -->
        <div class="tab-pane fade show active" id="meta">
            
            <!-- Resumen de Tarjetas -->
            <div class="row mb-4">
                <!-- Total -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Metas ({{ $anio }})</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMetas ?? 0 }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-clipboard-list fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completadas -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completadas</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $completadas ?? 0 }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendientes -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pendientes</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendientes ?? 0 }}</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progreso -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Cumplimiento Global</div>
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $porcentaje ?? 0 }}%</div>
                                        </div>
                                        <div class="col">
                                            <div class="progress progress-sm mr-2">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $porcentaje ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto"><i class="fas fa-percent fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Columna Izquierda: Gráficas -->
                <div class="col-lg-4">
                    <!-- Gráfica de Pastel Principal -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Estado de Metas {{ $isAdmin ? '(Global)' : '(Mis Metas)' }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-pie pt-4 pb-2">
                                <canvas id="metasPieChart"></canvas>
                            </div>
                            <div class="mt-4 text-center small">
                                <span class="mr-2"><i class="fas fa-circle text-success"></i> Completadas</span>
                                <span class="mr-2"><i class="fas fa-circle text-danger"></i> Pendientes</span>
                            </div>
                        </div>
                    </div>

                    <!-- Métricas de Responsables (Solo Admin) -->
                    @if($isAdmin && !empty($metricasResponsables))
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-dark">Rendimiento por Responsable</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th class="pl-3">Usuario</th>
                                            <th class="text-center">Total</th>
                                            <th class="text-center">% Ok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(array_slice($metricasResponsables, 0, 5) as $resp)
                                        <tr>
                                            <td class="pl-3 small font-weight-bold">{{ Str::limit($resp['nombre'], 15) }}</td>
                                            <td class="text-center small">{{ $resp['total'] }}</td>
                                            <td class="text-center small">
                                                <span class="badge badge-{{ $resp['rendimiento'] >= 80 ? 'success' : ($resp['rendimiento'] >= 50 ? 'warning' : 'danger') }}">
                                                    {{ $resp['rendimiento'] }}%
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Gráfica Extra para Usuario (Opcional según requerimiento) -->
                    @if(!$isAdmin)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">Mi Desempeño</h6>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-2">Resumen de cumplimiento asignado:</p>
                            @if($totalMetas > 0)
                                <h4 class="small font-weight-bold">Completadas <span class="float-right">{{ $completadas }} de {{ $totalMetas }}</span></h4>
                                <div class="progress mb-4">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <h4 class="small font-weight-bold">Pendientes <span class="float-right">{{ $pendientes }}</span></h4>
                                <div class="progress mb-4">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ 100 - $porcentaje }}%"></div>
                                </div>
                            @else
                                <p class="text-center small">No tienes metas asignadas.</p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Columna Derecha: Listados -->
                <div class="col-lg-8">
                    
                    <!-- Faltantes por Realizar -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 border-left-danger bg-white">
                            <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-exclamation-circle mr-1"></i> Pendientes por Realizar</h6>
                        </div>
                        <div class="card-body">
                            @if(count($faltantes) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                        <thead class="bg-light">
                                            <tr>
                                                <!-- CAMBIO: Se eliminó columna de fecha límite -->
                                                <th>Acción / Meta</th>
                                                <th>Responsable</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($faltantes->take(5) as $f)
                                            <tr>
                                                <td class="small">{{ Str::limit($f->uso_energia . ' - ' . $f->control_operacional, 50) }}</td>
                                                <td class="small">{{ $f->responsable->name ?? 'N/A' }}</td>
                                                <!-- CAMBIO: Se eliminó celda de fecha límite -->
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if(count($faltantes) > 5)
                                    <div class="text-center mt-2">
                                        <a href="{{ route('metas.index', ['anio' => $anio]) }}" class="small text-danger font-weight-bold">Ver todas las pendientes &rarr;</a>
                                    </div>
                                @endif
                            @else
                                <p class="text-center text-success my-3"><i class="fas fa-check mb-2"></i> ¡Excelente! No hay pendientes urgentes.</p>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <!-- Últimas Agregadas -->
                        <div class="col-md-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Últimas Agregadas</h6>
                                </div>
                                <ul class="list-group list-group-flush">
                                    @forelse($ultimasAgregadas as $ua)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="small">
                                            <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">{{ $ua->uso_energia }}</span>
                                            <span class="text-muted text-xs">{{ $ua->created_at->format('d/m/Y') }}</span>
                                        </div>
                                        @if($ua->cumple_si)
                                            <span class="badge badge-success badge-pill"><i class="fas fa-check"></i></span>
                                        @else
                                            <span class="badge badge-secondary badge-pill"><i class="fas fa-hourglass-start"></i></span>
                                        @endif
                                    </li>
                                    @empty
                                    <li class="list-group-item text-center small text-muted">Sin registros recientes.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <!-- Ya Completadas -->
                        <div class="col-md-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-success">Completadas Recientemente</h6>
                                </div>
                                <ul class="list-group list-group-flush">
                                    @forelse($yaCompletadas->take(5) as $yc)
                                    <li class="list-group-item">
                                        <div class="d-flex align-items-center">
                                            <div class="mr-3">
                                                <div class="icon-circle bg-success">
                                                    <i class="fas fa-check text-white"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="small text-gray-800 font-weight-bold text-truncate" style="max-width: 150px;">{{ $yc->control_operacional }}</div>
                                                <div class="small text-success mb-0">{{ $yc->responsable->name ?? 'Equipo' }}</div>
                                                
                                                <!-- CAMBIO: Agregada fecha de cumplimiento aquí -->
                                                @if($yc->fecha_cumplimiento)
                                                    <div class="small text-muted font-italic">
                                                        <i class="far fa-calendar-check mr-1"></i>{{ $yc->fecha_cumplimiento }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                    @empty
                                    <li class="list-group-item text-center small text-muted">Aún no hay metas completadas.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>

    <!-- SCRIPT PARA GRÁFICA DE METAS (PASTEL) -->
    @if(isset($chartMetasData))
    <script>
        var ctxPie = document.getElementById("metasPieChart");
        if(ctxPie) {
            var metasPieChart = new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: @json($chartMetasData['labels']),
                    datasets: [{
                        data: @json($chartMetasData['data']),
                        backgroundColor: @json($chartMetasData['colors']),
                        hoverBackgroundColor: ['#17a673', '#e02d1b'],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        caretPadding: 10,
                    },
                    legend: {
                        display: false
                    },
                    cutoutPercentage: 70,
                },
            });
        }
    </script>
    @endif
    
    <!-- SCRIPT ORIGINAL LÍNEA BASE (RESTAURADO) -->
    @if(!empty($tabla))
    <script>
        var ctx = document.getElementById("mainDashboardChart");
        if(ctx) {
            @php
                // --- LÓGICA DE FUSIÓN DE DATOS (Idéntica a Winter) ---

                // 1. Datos Históricos
                $fechas = array_column($tabla, 'fecha');
                $real = array_column($tabla, 'demanda_real');
                $pron = array_column($tabla, 'pronostico');
                $lsc = array_column($tabla, 'lsc');
                $lic = array_column($tabla, 'lic');

                // 2. Calcular Sigma para proyectar límites futuros
                $ultimoHist = end($tabla);
                $sigma = 0;
                if($ultimoHist) {
                    // LSC = Pron + 1.645 * Sigma  => Sigma = (LSC - Pron) / 1.645
                    $valLsc = isset($ultimoHist['lsc']) ? $ultimoHist['lsc'] : 0;
                    $valPron = isset($ultimoHist['pronostico']) ? $ultimoHist['pronostico'] : 0;
                    $sigma = ($valLsc - $valPron) / 1.645;
                }

                // 3. Datos Futuros
                // Verificar existencia para evitar errores si está vacío
                $pronFutData = isset($pronosticos) ? $pronosticos : [];
                $fechasFut = array_column($pronFutData, 'fecha');
                $pronFut = array_column($pronFutData, 'pronostico');
                
                $lscFut = [];
                $licFut = [];
                foreach($pronFut as $val) {
                    $lscFut[] = $val + ($sigma * 1.645);
                    $licFut[] = $val - ($sigma * 1.645);
                }

                // 4. Fusionar Arrays
                $allLabels = array_merge($fechas, $fechasFut);
                // Formatear fechas a "Mes Año"
                $allLabels = array_map(function($f){ return date('M y', strtotime($f)); }, $allLabels);

                // Rellenar Real con null para el futuro
                $allReal = array_merge($real, array_fill(0, count($pronFut), null));

                // Fusionar resto
                $allPron = array_merge($pron, $pronFut);
                $allLsc = array_merge($lsc, $lscFut);
                $allLic = array_merge($lic, $licFut);
            @endphp

            // Pasar a JS
            var labels = @json($allLabels);
            var realData = @json($allReal);
            var forecastData = @json($allPron);
            var lscData = @json($allLsc);
            var licData = @json($allLic);

            var myLineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: "LSC (Superior)",
                            data: lscData,
                            borderColor: "rgba(28, 200, 138, 0.5)", // Verde borde
                            backgroundColor: "rgba(28, 200, 138, 0.1)", // Verde relleno muy suave
                            pointRadius: 0,
                            borderWidth: 1,
                            borderDash: [5, 5],
                            fill: false
                        },
                        {
                            label: "LIC (Inferior)",
                            data: licData,
                            borderColor: "rgba(28, 200, 138, 0.5)",
                            backgroundColor: "rgba(28, 200, 138, 0.2)", // Relleno ENTRE LSC y LIC
                            pointRadius: 0,
                            borderWidth: 1,
                            borderDash: [5, 5],
                            fill: '-1' // Rellena hasta el dataset anterior (LSC)
                        },
                        {
                            label: "Demanda Real",
                            data: realData,
                            lineTension: 0.3,
                            borderColor: "#4e73df", // Azul Institucional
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
                            data: forecastData,
                            lineTension: 0.3,
                            borderColor: "#fd7e14", // Naranja Profesional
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
                            ticks: { maxTicksLimit: 12 } // Limitar etiquetas en X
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
                                // Formateador simple de números
                                return datasetLabel + ': ' + new Intl.NumberFormat().format(tooltipItem.yLabel);
                            }
                        }
                    }
                }
            });
        }
    </script>
    @endif
@endpush