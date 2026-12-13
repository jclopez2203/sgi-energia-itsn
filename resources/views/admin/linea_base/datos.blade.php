<!-- Path: resources/views/admin/linea_base/datos.blade.php -->
@extends('layouts.admin')

@section('title', 'Gestión de Datos')

@section('content')

<!-- Encabezado -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Centro de Datos Energéticos</h1>
    <div>
        <span class="badge badge-primary px-3 py-2 mr-2">
            <i class="fas fa-database mr-1"></i> Periodo Actual: {{ date('Y') }}
        </span>
    </div>
</div>

<!-- Mensajes Flash -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-left-success" role="alert">
    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-left-danger" role="alert">
    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
@endif

<!-- Tarjetas de Estadísticas (KPIs) -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Registros</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-list-ol fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Promedio Demanda</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['promedio'], 0) }} kWh</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-bolt fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Demanda Máxima</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['max_demanda'], 0) }} kWh</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-arrow-up fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Última Actualización</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \Carbon\Carbon::parse($stats['ultima_fecha'])->format('d M Y') }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <!-- Columna Izquierda: Ingreso Individual e Historial -->
    <div class="col-lg-5">
        
        <!-- Tabla de Últimos Registros -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i>Historial Reciente</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th>Periodo</th>
                                <th>Fecha</th>
                                <th class="text-right">Demanda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historicos as $dato)
                            <tr>
                                <td class="font-weight-bold">{{ $dato->periodo }}</td>
                                <td>{{ \Carbon\Carbon::parse($dato->fecha)->format('M Y') }}</td>
                                <td class="text-right font-weight-bold">{{ number_format($dato->demanda, 0) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-3">Sin datos registrados</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Paginación Ajustada -->
                <div class="p-3 d-flex justify-content-center" style="font-size: 0.8rem;">
                    {{ $historicos->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

    </div>

    <!-- Columna Derecha: Planificación Masiva -->
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-table mr-2"></i>Carga de Demanda Futura (Borrador)</h6>
                <span class="badge badge-info px-2">Próximos 12 Meses</span>
            </div>
            <div class="card-body">
                
                <div class="alert alert-info border-left-info shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x mr-3"></i>
                        <div>
                            <small>Utilice esta tabla para cargar datos masivamente. Los datos se guardan en un <strong>borrador temporal</strong> hasta que decida confirmarlos e integrarlos al historial oficial.</small>
                        </div>
                    </div>
                </div>

                <form action="{{ route('linea_base.temp.guardar') }}" method="POST" id="formBatch">
                    @csrf
                    <div class="table-responsive mb-4" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light sticky-top" style="z-index: 1;">
                                <tr>
                                    <th style="width: 5%">#</th>
                                    <th>Mes Proyectado</th>
                                    <th>Demanda Estimada</th>
                                    <th style="width: 10%">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proximosMeses as $index => $mes)
                                <tr>
                                    <td class="align-middle text-center font-weight-bold text-gray-500">{{ $mes['periodo'] }}</td>
                                    <td class="align-middle">
                                        <input type="hidden" name="fecha_futura[{{ $index + 1 }}]" value="{{ $mes['fecha'] }}">
                                        <input type="hidden" name="mes_futura[{{ $index + 1 }}]" value="{{ \Carbon\Carbon::parse($mes['fecha'])->month }}">
                                        <span class="font-weight-bold text-gray-700">{{ $mes['mes_nombre'] }}</span>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" 
                                               name="demanda_futura[{{ $index + 1 }}]" 
                                               value="{{ $mes['valor_temp'] }}" 
                                               class="form-control form-control-sm border-0 bg-light" 
                                               placeholder="Ingrese valor..."
                                               style="font-weight: 600; color: #4e73df;">
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($mes['status'] === 'saved')
                                            <i class="fas fa-check-circle text-success" title="Guardado en borrador"></i>
                                        @else
                                            <i class="fas fa-circle text-gray-200" title="Vacío"></i>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <button type="submit" class="btn btn-secondary btn-block shadow-sm">
                                <i class="fas fa-save mr-2"></i> Guardar Borrador
                            </button>
                        </div>
                        <div class="col-md-8">
                            <div class="btn-group d-flex" role="group">
                                <button type="button" class="btn btn-success w-100 shadow-sm" data-toggle="modal" data-target="#modalConfirmar" {{ $temporales->isEmpty() ? 'disabled' : '' }}>
                                    <i class="fas fa-check-double mr-2"></i> Confirmar e Integrar
                                </button>
                                <button type="submit" form="formLimpiar" class="btn btn-danger w-25 shadow-sm" {{ $temporales->isEmpty() ? 'disabled' : '' }} title="Limpiar Borrador">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Form oculto para limpiar -->
                <form action="{{ route('linea_base.temp.limpiar') }}" method="POST" id="formLimpiar" onsubmit="return confirm('¿Está seguro de borrar todo el borrador?');">
                    @csrf
                </form>

            </div>
        </div>
    </div>

</div>

<!-- Modal Confirmación -->
<div class="modal fade" id="modalConfirmar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-check-circle mr-2"></i>Confirmar Integración</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <img src="https://img.icons8.com/color/96/000000/data-backup.png" class="mb-3" style="width: 80px;">
                <p class="lead mb-2 text-gray-800 font-weight-bold">¿Qué desea hacer con el borrador?</p>
                <p class="small text-muted mb-4">Los datos se moverán al historial oficial y afectarán los cálculos del modelo.</p>
                
                <form action="{{ route('linea_base.temp.confirmar') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <button type="submit" name="accion" value="mantener" class="btn btn-outline-success btn-block py-3 font-weight-bold">
                                <i class="fas fa-copy d-block fa-2x mb-2"></i>
                                Confirmar y<br>MANTENER Borrador
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="submit" name="accion" value="limpiar" class="btn btn-success btn-block py-3 font-weight-bold shadow">
                                <i class="fas fa-file-import d-block fa-2x mb-2"></i>
                                Confirmar y<br>LIMPIAR Borrador
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT FIX: Mover modal al body -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Solución al problema del "Backdrop" (pantalla oscurecida).
        // Mueve el modal fuera de los contenedores relativos y lo pone al final del documento.
        var modalElement = document.getElementById('modalConfirmar');
        if(modalElement){
            document.body.appendChild(modalElement);
        }
    });
</script>

@endsection