<!-- Path: resources/views/admin/linea_base/estatico.blade.php -->
@extends('layouts.admin')

@section('title', 'Modelo Estático (Regresión Inicial)')

@section('content')

<!-- Encabezado -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modelo Estático (Cálculo de Regresión)</h1>
</div>

<!-- Mensaje Informativo (Importante) -->
<div class="alert alert-info border-left-info shadow-sm mb-4" role="alert">
    <div class="d-flex align-items-center">
        <div class="mr-3">
            <i class="fas fa-info-circle fa-2x text-info"></i>
        </div>
        <div>
            <h5 class="alert-heading font-weight-bold mb-1">Función de este Modelo</h5>
            <p class="mb-0 small">
                Este cálculo se utiliza <strong>exclusivamente</strong> para obtener la regresión lineal base. 
                Estos valores permiten inicializar el <strong>Nivel (Intercepto)</strong> y la <strong>Tendencia (Pendiente)</strong> 
                necesarios para el arranque del <a href="{{ route('linea_base.winter') }}" class="font-weight-bold text-info" style="text-decoration: underline;">Modelo Holt-Winters</a>.
            </p>
        </div>
    </div>
</div>

<!-- Tarjetas de Métricas (Separadas para Nivel y Tendencia) -->
<div class="row mb-4">
    <!-- Tarjeta 1: Ecuación Completa -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Ecuación de Regresión (Y = a + bt)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Y = {{ number_format($regresion['intercepto'], 2) }} + {{ number_format($regresion['pendiente'], 2) }} * t
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calculator fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta 2: Nivel (Intercepto) -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Nivel Inicial (Intercepto a)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($regresion['intercepto'], 4) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta 3: Tendencia (Pendiente) -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Tendencia (Pendiente b)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($regresion['pendiente'], 4) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Datos con ScrollView -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Datos para el Cálculo de Regresión</h6>
    </div>
    <div class="card-body p-0">
        <!-- Scroll vertical añadido aquí -->
        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
            <table class="table table-striped table-hover mb-0" width="100%" cellspacing="0">
                <!-- Header Sticky para que no se pierda al hacer scroll -->
                <thead style="background-color: #4e73df; color: white; position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th style="width: 10%;" class="text-center">Periodo (t)</th>
                        <th style="width: 20%;">Fecha</th>
                        <th style="width: 35%;" class="text-center">Demanda Real</th>
                        <th style="width: 35%;" class="text-center">Demanda Desestacionalizada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tabla as $row)
                    <tr>
                        <td class="text-center font-weight-bold text-gray-600">{{ $row['periodo'] }}</td>
                        <td class="font-weight-bold text-gray-700">
                            <i class="far fa-calendar-alt mr-2 text-gray-400"></i>{{ \Carbon\Carbon::parse($row['fecha'])->format('M Y') }}
                        </td>
                        <td class="text-center font-weight-bold text-dark">
                            {{ number_format($row['demanda_real'], 0) }}
                        </td>
                        <td class="text-center text-primary">
                            {{ $row['demanda_desest'] ? number_format($row['demanda_desest'], 0) : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection