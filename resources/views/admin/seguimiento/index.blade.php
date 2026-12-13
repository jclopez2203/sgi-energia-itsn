@extends('layouts.admin')

@section('title', 'Seguimiento y Desempeño')

@section('content')

<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
</style>

<!-- Encabezado y Selector Inteligente -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Seguimiento y Desempeño Energético</h1>
    
    <div class="d-flex align-items-center">
        <label class="mr-2 mb-0 font-weight-bold text-gray-600">Año:</label>
        <form method="GET" action="{{ route('seguimiento.index') }}">
            <select name="anio" class="form-control form-control-sm border-left-primary font-weight-bold text-primary shadow-sm" onchange="this.form.submit()">
                @foreach($anios as $a)
                    <option value="{{ $a }}" {{ $anio == $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span>&times;</span></button>
    </div>
@endif

<!-- SECCIÓN DE ANÁLISIS VISUAL (Ahora visible siempre) -->
<div class="row mb-4">
    
    <!-- Tarjeta Consumo -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Consumo Real vs Meta</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpis['consumo_real_total'], 0) }} <small>kW</small></div>
                        <div class="small text-gray-500">Meta: {{ number_format($kpis['consumo_meta_total'], 0) }} kW</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bolt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta Costo -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Gasto Real vs Meta</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($kpis['costo_real_total'], 0) }}</div>
                        <div class="small text-gray-500">Ppt: ${{ number_format($kpis['costo_meta_total'], 0) }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta Desempeño (Semaforo) -->
    <div class="col-xl-3 col-md-6 mb-4">
        @php
            $isPositive = $kpis['diff_consumo'] >= 0; // Positivo significa ahorro
            $colorClass = $isPositive ? 'success' : 'danger';
            $icon = $isPositive ? 'fa-arrow-down' : 'fa-arrow-up';
            $texto = $isPositive ? 'Ahorro Energético' : 'Sobreconsumo';
        @endphp
        <div class="card border-left-{{ $colorClass }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-{{ $colorClass }} text-uppercase mb-1">{{ $texto }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format(abs($kpis['porcentaje_ahorro']), 1) }}%
                            <small class="text-{{ $colorClass }}"><i class="fas {{ $icon }}"></i></small>
                        </div>
                         <div class="small text-gray-500">{{ $isPositive ? 'Bajo la meta' : 'Sobre la meta' }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percent fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mini Gráfico de Barras Mejorado -->
    <div class="col-xl-3 col-md-6 mb-4">
         <div class="card shadow h-100">
            <div class="card-body p-2 d-flex flex-column">
                <!-- Título pequeño flotante para contexto -->
                <div class="text-xs font-weight-bold text-gray-500 text-uppercase text-center mb-1">Tendencia Anual</div>
                <!-- CORRECCIÓN: Contenedor con position relative y altura relativa para evitar crecimiento infinito -->
                <div style="position: relative; flex: 1; min-height: 80px;">
                    <canvas id="miniChart"></canvas>
                </div>
            </div>
         </div>
    </div>
</div>

<!-- FORMULARIO DE EDICIÓN MASIVA -->
<form action="{{ route('seguimiento.update') }}" method="POST">
@csrf

@foreach($porTipo as $tipo => $datosTipo)
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white border-bottom-primary d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-2"></i>{{ $tipo }} - Detalle Mensual {{ $anio }}</h6>
        <button type="submit" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
            <i class="fas fa-save mr-1"></i> Guardar Todo
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Semestre 1 -->
            <div class="col-lg-6 border-right">
                <h6 class="text-xs font-weight-bold text-uppercase text-gray-500 mb-3 text-center">Semestre 1 (Ene - Jun)</h6>
                @include('admin.seguimiento.partials.tabla_semestre', ['meses' => $datosTipo->whereBetween('mes', [1, 6])])
            </div>

            <!-- Semestre 2 -->
            <div class="col-lg-6">
                <h6 class="text-xs font-weight-bold text-uppercase text-gray-500 mb-3 text-center">Semestre 2 (Jul - Dic)</h6>
                @include('admin.seguimiento.partials.tabla_semestre', ['meses' => $datosTipo->whereBetween('mes', [7, 12])])
            </div>
        </div>
    </div>
</div>
@endforeach

</form>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<script>
    var ctx = document.getElementById("miniChart");
    
    // Datos PHP a JS
    var realData = @json($chartData['real']);
    var metaData = @json($chartData['meta']);
    var labels = @json($chartData['labels']);

    // LOGICA DE COLORES INTELIGENTE
    // Si Consumo Real > Meta => Rojo (Alerta)
    // Si Consumo Real <= Meta => Azul (Controlado)
    var barColors = realData.map((val, i) => {
        // Parsear a float por seguridad
        var vReal = parseFloat(val);
        var vMeta = parseFloat(metaData[i]);
        return (vReal > vMeta) ? '#e74a3b' : '#4e73df'; 
    });
    
    // Colores Hover un poco más oscuros
    var barHoverColors = realData.map((val, i) => {
        var vReal = parseFloat(val);
        var vMeta = parseFloat(metaData[i]);
        return (vReal > vMeta) ? '#c0392b' : '#2e59d9'; 
    });

    var myBarChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
        {
          label: "Línea Base (Meta)",
          type: 'line',
          backgroundColor: "rgba(28, 200, 138, 0.05)",
          borderColor: "#1cc88a", // Verde Meta
          pointRadius: 0, // Puntos ocultos para limpieza
          pointHoverRadius: 4,
          borderWidth: 2,
          borderDash: [5, 5], // LÍNEA PUNTEADA (Estilo visual de "Límite")
          fill: false,
          data: metaData,
          order: 1 // Capa superior
        }, 
        {
          label: "Consumo Real",
          backgroundColor: barColors, // Array dinámico de colores
          hoverBackgroundColor: barHoverColors,
          borderColor: barColors,
          borderWidth: 1,
          data: realData,
          order: 2 // Capa inferior
        }],
      },
      options: {
        maintainAspectRatio: false,
        layout: { padding: { left: 5, right: 5, top: 10, bottom: 0 } },
        scales: {
          xAxes: [{ 
            display: false, // Ocultar eje X para look minimalista
            gridLines: { display: false } 
          }], 
          yAxes: [{ 
            display: false, // Ocultar eje Y para maximizar espacio
            gridLines: { display: false },
            ticks: { beginAtZero: true }
          }], 
        },
        legend: { display: false },
        tooltips: {
          intersect: false,
          mode: 'index',
          callbacks: {
              label: function(tooltipItem, chart) {
                  var label = chart.datasets[tooltipItem.datasetIndex].label || '';
                  return label + ': ' + new Intl.NumberFormat().format(tooltipItem.yLabel) + ' kW';
              }
          }
        }
      }
    });
</script>
@endpush