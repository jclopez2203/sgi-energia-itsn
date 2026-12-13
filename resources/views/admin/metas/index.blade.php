@extends('layouts.admin')

@section('title', 'Plan de Acciones Energéticas')

@section('styles')
<style>
    /* Estilos Profesionales (Inspirado en Inventario) */
    .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #aab7cf #f8f9fa;
    }
    
    /* Encabezados de tabla elegantes */
    .table thead th {
        font-size: 0.85rem; /* Texto más grande */
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background-color: #f8f9fc;
        color: #5a5c69;
        border-bottom: 2px solid #e3e6f0;
        vertical-align: middle;
        text-align: center;
    }
    
    /* Celdas de cuerpo con texto más legible */
    .table tbody td {
        vertical-align: middle !important;
        font-size: 0.95rem; /* Aumento de tamaño solicitado */
        color: #3a3b45;
    }

    /* Badges suaves para mejor estética */
    .badge-soft-success { background-color: #e6fffa; color: #1cc88a; border: 1px solid #b2f5ea; }
    .badge-soft-danger { background-color: #fff5f5; color: #e74a3b; border: 1px solid #feb2b2; }
    .badge-soft-primary { background-color: #ebf8ff; color: #4e73df; border: 1px solid #bee3f8; }
    .badge-soft-secondary { background-color: #f1f3f9; color: #858796; border: 1px solid #d1d3e2; }
    .badge-soft-info { background-color: #e0f2f1; color: #00897b; border: 1px solid #b2dfdb; } /* Nuevo para Control */

    /* Botones circulares refinados */
    .btn-circle.btn-sm {
        width: 35px;
        height: 35px;
        padding: 0;
        font-size: 0.9rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 2px;
    }

    /* Hover en filas */
    .table-hover tbody tr:hover {
        background-color: #f8f9fc;
    }
    
    /* Truncado de texto elegante */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 250px;
    }
</style>
@endsection

@section('content')

<!-- Header y Controles -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-clipboard-list text-primary mr-2"></i>Plan de Acciones {{ $anio }}
    </h1>
    
    <div class="d-flex">
        <!-- Selector de Año -->
        <form method="GET" action="{{ route('metas.index') }}" class="mr-3 form-inline">
            <label class="mr-2 font-weight-bold text-gray-600">Año:</label>
            <select name="anio" class="form-control shadow-sm border-0 bg-white" onchange="this.form.submit()" style="font-weight: bold; color: #4e73df;">
                @foreach($aniosDisponibles as $a)
                    <option value="{{ $a }}" {{ $anio == $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </form>

        <button class="btn btn-primary shadow-sm mr-2 font-weight-bold" data-toggle="modal" data-target="#modalCrear">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Nueva Acción
        </button>

        <button class="btn btn-light border shadow-sm text-gray-600" data-toggle="modal" data-target="#modalClonar" title="Copiar estructura de otro año">
            <i class="fas fa-copy fa-sm mr-1"></i> Iniciar Año
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-left-success shadow-sm alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span>&times;</span></button>
    </div>
@endif

<!-- Tabla Principal -->
<div class="card shadow mb-4 border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="min-width: 1600px;"> <!-- Aumentado ancho mín para acomodar columnas -->
                <thead>
                    <tr>
                        <th style="width: 10%">Uso Energía</th>
                        <th style="width: 12%">Control Operacional</th>
                        <th style="width: 4%">SI</th>
                        <th style="width: 4%">NO</th>
                        <th style="width: 15%">Evidencia</th>
                        <th style="width: 15%">Acciones</th>
                        <th style="width: 8%">Fecha</th>
                        <th style="width: 15%">Responsables</th> <!-- Columna Unificada -->
                        <th style="width: 100px">Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metas as $meta)
                    <tr>
                        <!-- Uso -->
                        <td class="font-weight-bold text-primary">
                            {{ $meta->uso_energia }}
                        </td>
                        
                        <!-- Control -->
                        <td>
                            <span class="text-gray-800 font-weight-bold">{{ $meta->control_operacional }}</span>
                            <div class="small text-muted mt-1">Frecuencia: {{ $meta->frecuencia_control ?? 'N/A' }}</div>
                        </td>
                        
                        <!-- Cumplimiento Checkboxes Interactivos -->
                        <td class="text-center">
                            <form action="{{ route('metas.update', $meta->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="cumple_si" value="0"> <!-- Fallback -->
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkSi{{$meta->id}}" name="cumple_si" value="1" 
                                           {{ $meta->cumple_si ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="custom-control-label" for="checkSi{{$meta->id}}"></label>
                                </div>
                            </form>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('metas.update', $meta->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="cumple_no" value="0"> <!-- Fallback -->
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkNo{{$meta->id}}" name="cumple_no" value="1" 
                                           {{ $meta->cumple_no ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="custom-control-label" for="checkNo{{$meta->id}}"></label>
                                </div>
                            </form>
                        </td>
                        
                        <!-- Evidencia (Truncada) -->
                        <td>
                            <div class="text-truncate-2 text-gray-600 small font-italic">
                                {{ $meta->evidencia ?? 'Sin evidencia registrada' }}
                            </div>
                        </td>
                        
                        <!-- Acciones (Truncada) -->
                        <td>
                            <div class="text-truncate-2">
                                {{ $meta->accion_descripcion ?? '---' }}
                            </div>
                        </td>
                        
                        <!-- Fecha -->
                        <td class="text-center">
                            @if($meta->fecha_cumplimiento)
                                <span class="badge badge-soft-secondary px-2 py-1">
                                    <i class="far fa-calendar-alt mr-1"></i>{{ $meta->fecha_cumplimiento }}
                                </span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        
                        <!-- Responsables (Unificados) -->
                        <td>
                            <div class="d-flex flex-column">
                                @if($meta->responsable)
                                    <div class="mb-1" title="Responsable de Acción">
                                        <i class="fas fa-user text-primary mr-1" style="font-size: 0.75rem;"></i>
                                        <span class="small font-weight-bold text-gray-700">{{ Str::limit($meta->responsable->name, 15) }}</span>
                                    </div>
                                @endif
                                @if($meta->responsableControl)
                                    <div title="Responsable de Control">
                                        <i class="fas fa-user-shield text-info mr-1" style="font-size: 0.75rem;"></i>
                                        <span class="small font-weight-bold text-gray-600">{{ Str::limit($meta->responsableControl->name, 15) }}</span>
                                    </div>
                                @endif
                                @if(!$meta->responsable && !$meta->responsableControl)
                                    <span class="badge badge-light text-muted border">Sin asignar</span>
                                @endif
                            </div>
                        </td>
                        
                        <!-- Botones de Acción -->
                        <td class="text-center">
                            <div class="btn-group">
                                <!-- Ver Detalle (NUEVO) -->
                                <button class="btn btn-circle btn-sm btn-info shadow-sm" onclick='verMeta(@json($meta), @json($meta->responsable), @json($meta->responsableControl))' title="Ver Detalle Completo">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Editar -->
                                <button class="btn btn-circle btn-sm btn-warning shadow-sm" onclick='editarMeta(@json($meta))' title="Editar">
                                    <i class="fas fa-pen"></i>
                                </button>
                                
                                <!-- Eliminar -->
                                <button class="btn btn-circle btn-sm btn-danger shadow-sm" onclick="confirmarEliminar({{ $meta->id }})" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5"> <!-- Actualizado colspan a 10 -->
                            <img src="https://img.icons8.com/color/96/000000/empty-box.png" class="mb-3 opacity-50" style="width: 64px;">
                            <p class="text-gray-500 mb-0">No hay acciones registradas para el año <strong>{{ $anio }}</strong>.</p>
                            <button class="btn btn-link btn-sm" data-toggle="modal" data-target="#modalCrear">Crear la primera acción</button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================================================================================= -->
<!-- MODALES -->
<!-- ================================================================================= -->

<!-- Modal VER DETALLE (NUEVO) -->
<div class="modal fade" id="modalVer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-info-circle mr-2"></i>Detalle de la Acción</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body bg-light">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="small text-muted font-weight-bold text-uppercase">Uso de Energía</label>
                                <div class="h5 font-weight-bold text-primary" id="vUso"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted font-weight-bold text-uppercase">Control Operacional</label>
                                <div class="h6 font-weight-bold text-dark" id="vControl"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="small text-muted font-weight-bold text-uppercase">Estado</label>
                                <div id="vEstado"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted font-weight-bold text-uppercase">Frecuencia</label>
                                <div class="text-dark" id="vFrecuencia"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white font-weight-bold text-gray-700">Evidencia</div>
                            <div class="card-body bg-white text-gray-800" id="vEvidencia" style="white-space: pre-wrap;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-white font-weight-bold text-gray-700">Acciones a Realizar</div>
                            <div class="card-body bg-white text-gray-800" id="vAccion" style="white-space: pre-wrap;"></div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mt-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4 border-right">
                                <label class="small text-muted mb-0">Fecha Cumplimiento</label>
                                <div class="font-weight-bold text-dark" id="vFecha"></div>
                            </div>
                            <div class="col-md-4 border-right">
                                <label class="small text-muted mb-0">Responsable Acción</label>
                                <div class="font-weight-bold text-primary" id="vResp"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted mb-0">Responsable Control</label>
                                <div class="font-weight-bold text-info" id="vRespControl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear/Editar (DISEÑO MEJORADO) -->
<div class="modal fade" id="modalCrear" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalTitle">Nueva Acción Energética</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formMeta" action="{{ route('metas.store') }}" method="POST">
                @csrf
                <div id="methodPut"></div>
                <input type="hidden" name="anio" id="iAnio" value="{{ $anio }}">
                
                <div class="modal-body bg-light">
                    <!-- Fila 1 -->
                    <div class="row form-group">
                        <div class="col-md-4">
                            <label class="font-weight-bold text-gray-700">Uso de Energía</label>
                            <input type="text" name="uso_energia" id="iUso" class="form-control" placeholder="Ej: CLIMATIZACIÓN" required>
                        </div>
                        <div class="col-md-8">
                            <label class="font-weight-bold text-gray-700">Control Operacional / Tipo</label>
                            <input type="text" name="control_operacional" id="iControl" class="form-control" placeholder="Ej: Buenas prácticas" required>
                        </div>
                    </div>

                    <!-- Fila 2: Cumplimiento -->
                    <div class="row form-group border p-3 mx-0 rounded bg-white shadow-sm align-items-center">
                        <div class="col-md-2 text-center border-right">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="cumple_si" id="iSi" class="custom-control-input">
                                <label class="custom-control-label font-weight-bold text-success" for="iSi">CUMPLE (SI)</label>
                            </div>
                        </div>
                        <div class="col-md-8 px-4">
                            <label class="font-weight-bold text-secondary mb-1">Evidencia de Cumplimiento</label>
                            <textarea name="evidencia" id="iEvidencia" class="form-control" rows="2" placeholder="Describir evidencia..."></textarea>
                        </div>
                        <div class="col-md-2 text-center border-left">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="cumple_no" id="iNo" class="custom-control-input">
                                <label class="custom-control-label font-weight-bold text-danger" for="iNo">NO CUMPLE</label>
                            </div>
                        </div>
                    </div>

                    <!-- Fila 3 -->
                    <div class="form-group mt-3">
                        <label class="font-weight-bold text-gray-700">Acciones (Descripción detallada)</label>
                        <textarea name="accion_descripcion" id="iAccion" class="form-control border-left-primary" rows="3"></textarea>
                    </div>

                    <!-- Fila 4 -->
                    <div class="row form-group">
                        <div class="col-md-4">
                            <label class="font-weight-bold text-gray-700">Fecha Cumplimiento</label>
                            <input type="text" name="fecha_cumplimiento" id="iFecha" class="form-control" placeholder="Ej: Agosto 2025">
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold text-gray-700">Frecuencia Control</label>
                            <input type="text" name="frecuencia_control" id="iFrecuencia" class="form-control" placeholder="Ej: Anual">
                        </div>
                    </div>

                    <!-- Fila 5: Responsables -->
                    <div class="row form-group bg-white p-3 border rounded mx-0 shadow-sm mt-3">
                        <div class="col-md-6 border-right">
                            <label class="font-weight-bold text-primary"><i class="fas fa-user mr-1"></i> Responsable de Acción</label>
                            <select name="responsable_id" id="iRespId" class="form-control">
                                <option value="">-- Seleccionar Usuario --</option>
                                @foreach($usuarios as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 pl-4">
                            <label class="font-weight-bold text-info"><i class="fas fa-user-shield mr-1"></i> Responsable del Control</label>
                            <select name="responsable_control_id" id="iRespControlId" class="form-control">
                                <option value="">-- Seleccionar Usuario --</option>
                                @foreach($usuarios as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 font-weight-bold shadow">Guardar Acción</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Clonar Año -->
<div class="modal fade" id="modalClonar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title font-weight-bold">Iniciar Nuevo Año</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('metas.duplicar') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info border-left-info shadow-sm">
                        <i class="fas fa-info-circle mr-1"></i> Esta opción copia toda la estructura de acciones de un año anterior al nuevo año, reseteando los estados de cumplimiento.
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Copiar desde:</label>
                        <select name="anio_origen" class="form-control">
                            @foreach($aniosDisponibles as $a)
                                <option value="{{ $a }}">{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nuevo Año:</label>
                        <input type="number" name="anio_nuevo" class="form-control font-weight-bold" value="{{ $anio + 1 }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary shadow-sm">Duplicar Estructura</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold">Confirmar Eliminación</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <p class="font-weight-bold text-gray-800 mb-1">¿Está seguro de eliminar esta acción?</p>
                <p class="small text-gray-600 mb-0">Esta operación no se puede deshacer.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <form id="formEliminar" action="" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger shadow">Sí, Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Solución para modales oscuros
        $('.modal').appendTo("body"); 
    });

    // Función para ver el detalle en modo lectura
    function verMeta(meta, responsable, responsableControl) {
        $('#vUso').text(meta.uso_energia);
        $('#vControl').text(meta.control_operacional);
        
        let estadoHtml = '';
        if(meta.cumple_si) estadoHtml += '<span class="badge badge-success mr-1">CUMPLE (SI)</span>';
        if(meta.cumple_no) estadoHtml += '<span class="badge badge-danger">NO CUMPLE</span>';
        if(!meta.cumple_si && !meta.cumple_no) estadoHtml += '<span class="badge badge-secondary">Sin evaluar</span>';
        $('#vEstado').html(estadoHtml);
        
        $('#vFrecuencia').text(meta.frecuencia_control || 'N/A');
        $('#vEvidencia').text(meta.evidencia || 'Sin evidencia registrada.');
        $('#vAccion').text(meta.accion_descripcion || 'Sin acciones registradas.');
        $('#vFecha').text(meta.fecha_cumplimiento || 'N/A');
        
        $('#vResp').text(responsable ? responsable.name : 'Sin asignar');
        $('#vRespControl').text(responsableControl ? responsableControl.name : 'Sin asignar');

        $('#modalVer').modal('show');
    }

    function editarMeta(meta) {
        $('#modalTitle').text('Editar Acción');
        $('#formMeta').attr('action', '/admin/metas/' + meta.id);
        $('#methodPut').html('<input type="hidden" name="_method" value="PUT">');
        
        $('#iAnio').val(meta.anio);
        $('#iUso').val(meta.uso_energia);
        $('#iControl').val(meta.control_operacional);
        $('#iEvidencia').val(meta.evidencia);
        $('#iAccion').val(meta.accion_descripcion);
        $('#iFecha').val(meta.fecha_cumplimiento);
        $('#iFrecuencia').val(meta.frecuencia_control);
        
        $('#iSi').prop('checked', meta.cumple_si == 1);
        $('#iNo').prop('checked', meta.cumple_no == 1);
        
        $('#iRespId').val(meta.responsable_id);
        $('#iRespControlId').val(meta.responsable_control_id);

        $('#modalCrear').modal('show');
    }

    function confirmarEliminar(id) {
        $('#formEliminar').attr('action', '/admin/metas/' + id);
        $('#modalEliminar').modal('show');
    }

    $('#modalCrear').on('hidden.bs.modal', function () {
        $('#modalTitle').text('Nueva Acción Energética');
        $('#formMeta').attr('action', "{{ route('metas.store') }}");
        $('#methodPut').html('');
        $('#formMeta')[0].reset();
        $('#iAnio').val('{{ $anio }}'); 
    });
</script>
@endpush