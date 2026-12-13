@extends('layouts.admin')

@section('title', 'Inventario Energético')

@section('styles')
<style>
    .table-responsive {
        /* Scrollbar personalizado sutil */
        scrollbar-width: thin;
        scrollbar-color: #aab7cf #f8f9fa;
    }
    .table thead th {
        font-size: 0.70rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background-color: #f8f9fc;
        color: #858796;
        border-bottom: 2px solid #e3e6f0;
        vertical-align: middle;
    }
    .table tbody td {
        vertical-align: middle !important;
        font-size: 0.8rem;
    }
    .font-mono {
        font-family: 'Consolas', 'Monaco', monospace; /* Para alinear números decimales */
    }
    .badge-soft-danger { background-color: #fce8e6; color: #e74a3b; border: 1px solid #f8b4b4; }
    .badge-soft-warning { background-color: #fefacc; color: #f6c23e; border: 1px solid #ffeeba; }
    .badge-soft-secondary { background-color: #eaecf4; color: #858796; border: 1px solid #d1d3e2; }
    
    /* Estilo para los inputs de solo lectura que parecen cálculos */
    .input-readonly-calc {
        background-color: #f8f9fc !important;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')

<!-- Header de Sección -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Matriz de Inventario Energético</h1>
        <p class="mb-0 text-muted small">Gestión detallada de equipos y consumo (Libro 3 ISO-50001)</p>
    </div>
    <div>
        <button class="btn btn-success btn-sm shadow-sm mr-2" data-toggle="modal" data-target="#modalImportar">
            <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i> Importar Excel
        </button>
        <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalCrear">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Nuevo Registro
        </button>
    </div>
</div>

<!-- Alertas -->
@if(session('success'))
    <div class="alert alert-success border-left-success shadow-sm alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-left-danger shadow-sm alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<!-- Tarjeta Principal -->
<div class="card shadow mb-4 border-bottom-primary">
    <!-- Toolbar de Filtros -->
    <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-1"></i> Listado de Equipos</h6>
        
        <form method="GET" action="{{ route('inventario.index') }}" class="form-inline m-0">
            <div class="input-group input-group-sm mr-2">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-gray-400"></i></span>
                </div>
                <input type="text" class="form-control bg-light border-0 small" name="search" placeholder="Buscar equipo, lugar..." value="{{ request('search') }}">
            </div>

            <select name="uso_energia" class="custom-select custom-select-sm mr-2 bg-light border-0" onchange="this.form.submit()">
                <option value="">-- Filtrar por Uso --</option>
                @foreach($usos as $uso)
                    <option value="{{ $uso }}" {{ request('uso_energia') == $uso ? 'selected' : '' }}>{{ $uso }}</option>
                @endforeach
            </select>

            @if(request()->has('search') || request()->has('uso_energia'))
                <a href="{{ route('inventario.index') }}" class="btn btn-secondary btn-sm" title="Limpiar Filtros"><i class="fas fa-times"></i></a>
            @else
                <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="pl-3">Ubicación / Área</th>
                        <th>Equipo & Característica</th>
                        <th>Uso / Actividad</th>
                        <th>Tipo Energía</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-right">Potencia (W)</th>
                        <th class="text-center">Hrs/Día</th>
                        <th class="text-right">Consumo Mes</th>
                        <th class="text-center">Prioridad</th>
                        <th>Responsable</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventarios as $item)
                    <tr>
                        <td class="pl-3">
                            <div class="font-weight-bold text-dark">{{ $item->lugar }}</div>
                            <div class="small text-muted">{{ $item->sub_area }}</div>
                        </td>
                        <td>
                            <div class="font-weight-bold">{{ $item->equipo }}</div>
                            <small class="text-muted d-block text-truncate" style="max-width: 150px;">
                                {{ $item->caracteristica ? $item->caracteristica . ' W' : '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="badge badge-light border">{{ $item->uso_energia }}</span>
                            <div class="small text-muted mt-1">{{ Str::limit($item->actividad, 20) }}</div>
                        </td>
                        <td>
                            {{ $item->tipo_energia }} 
                            <span class="small text-gray-500">({{ $item->unidad_energia }})</span>
                        </td>
                        <td class="text-center font-weight-bold">{{ $item->cantidad }}</td>
                        <td class="text-right font-mono">{{ number_format($item->total_energia, 2) }}</td>
                        <td class="text-center">{{ $item->uso_diario }}</td>
                        <td class="text-right">
                            <span class="font-mono font-weight-bold text-primary">
                                {{ number_format($item->consumo_mensual, 2) }}
                            </span>
                        </td>
                        
                        <!-- Lógica de Prioridad Mejorada con Badges -->
                        <td class="text-center">
                            @if($item->prioridad == 'indispensable')
                                <span class="badge badge-pill badge-soft-danger px-2">Indispensable</span>
                            @elseif($item->prioridad == 'complementaria')
                                <span class="badge badge-pill badge-soft-warning px-2">Complementaria</span>
                            @else
                                <span class="badge badge-pill badge-soft-secondary px-2">No Requerida</span>
                            @endif
                        </td>
                        
                        <td>
                            <div class="small text-dark">{{ $item->responsable }}</div>
                            <div class="small text-muted" style="font-size: 0.7rem;">{{ $item->usuario_beneficiado }}</div>
                        </td>
                        
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-outline-info" onclick='editarItem(@json($item))' title="Editar">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="confirmarBorrado({{ $item->id }})" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            <!-- Formulario oculto para borrado -->
                            <form id="delete-form-{{ $item->id }}" action="{{ route('inventario.destroy', $item->id) }}" method="POST" style="display: none;">
                                @csrf @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5">
                            <img src="[https://img.icons8.com/clouds/100/000000/empty-box.png](https://img.icons8.com/clouds/100/000000/empty-box.png)" alt="Sin datos" class="mb-3 opacity-50">
                            <p class="text-gray-500 mb-0">No se encontraron registros en el inventario.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Paginación -->
        <div class="card-footer py-3 d-flex justify-content-end bg-white">
            {{ $inventarios->withQueryString()->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- Modal Importar (SEGURO) -->
<div class="modal fade" id="modalImportar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header Verde/Azul para indicar operación segura -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-excel mr-2"></i> Importar Inventario</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            
            <form action="{{ route('inventario.importar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 text-center">
                    
                    <div class="mb-3">
                        <i class="fas fa-file-import fa-3x text-success mb-2"></i>
                    </div>
                    
                    <!-- Mensaje informativo amigable -->
                    <div class="alert alert-info text-left shadow-sm border-left-info" role="alert">
                        <h6 class="alert-heading font-weight-bold text-info"><i class="fas fa-info-circle mr-1"></i> Modo de Importación Segura</h6>
                        <hr>
                        <p class="mb-0 small text-dark">
                            El sistema analizará el archivo Excel:
                            <ul class="mb-0 pl-3 mt-2">
                                <li>Si el equipo <strong>NO existe</strong>, se agregará como nuevo.</li>
                                <li>Si el equipo <strong>YA existe</strong> (mismo lugar, sub-área y nombre), se omitirá para no duplicarlo ni modificarlo.</li>
                            </ul>
                        </p>
                    </div>

                    <p class="mb-3 text-muted">Selecciona el archivo <strong>Libro3.xlsx</strong> para agregar nuevos registros.</p>
                    
                    <div class="custom-file text-left mb-4">
                        <input type="file" class="custom-file-input" name="archivo_excel" id="customFile" required accept=".xlsx, .xls">
                        <label class="custom-file-label" for="customFile">Elegir archivo...</label>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success shadow-sm">
                        <i class="fas fa-upload mr-1"></i> Procesar Archivo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Crear/Editar ACTUALIZADO (Con Lógica de Negocio y Datalists) -->
<div class="modal fade" id="modalCrear" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title font-weight-bold" id="modalTitle"><i class="fas fa-edit mr-2"></i> Registro de Equipo</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            
            <form id="formInventario" action="{{ route('inventario.store') }}" method="POST">
                @csrf
                <div id="methodPut"></div>
                
                <div class="modal-body bg-light">
                    
                    <!-- BLOQUE 1: UBICACIÓN -->
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body py-3">
                            <h6 class="text-primary font-weight-bold mb-3 border-bottom pb-2">Ubicación y Clasificación</h6>
                            <div class="row form-group">
                                <!-- LUGAR (Datalist) -->
                                <div class="col-md-3">
                                    <label class="small font-weight-bold text-dark">Lugar</label>
                                    <input type="text" name="lugar" id="iLugar" class="form-control" list="listLugares" required placeholder="Seleccione o escriba...">
                                    <datalist id="listLugares">
                                        @foreach($lugaresOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>
                                <!-- SUB AREA (Datalist) -->
                                <div class="col-md-3">
                                    <label class="small font-weight-bold text-dark">Sub-Area</label>
                                    <input type="text" name="sub_area" id="iSub" class="form-control" list="listSub" placeholder="Seleccione o escriba...">
                                    <datalist id="listSub">
                                        @foreach($subareasOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>
                                <!-- USO (Datalist) -->
                                <div class="col-md-3">
                                    <label class="small font-weight-bold text-dark">Uso Energía</label>
                                    <input type="text" name="uso_energia" id="iUso" class="form-control" list="listUsos" placeholder="Seleccione o escriba...">
                                    <datalist id="listUsos">
                                        @foreach($usos as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-3">
                                    <label class="small font-weight-bold text-dark">Actividad</label>
                                    <input type="text" name="actividad" id="iAct" class="form-control" placeholder="Descripción breve">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 2: DATOS TÉCNICOS Y CÁLCULOS -->
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body py-3">
                            <h6 class="text-info font-weight-bold mb-3 border-bottom pb-2">Especificaciones y Consumo</h6>
                            
                            <!-- Fila de Datos Básicos -->
                            <div class="row form-group">
                                <div class="col-md-4">
                                    <label class="small font-weight-bold text-dark">Nombre del Equipo</label>
                                    <input type="text" name="equipo" id="iEquipo" class="form-control" required placeholder="Ej. Lámpara LED, Motor...">
                                </div>
                                
                                <!-- Característica de Consumo (Input Numérico) -->
                                <div class="col-md-4">
                                    <label class="small font-weight-bold text-success">Característica de Consumo del Equipo</label>
                                    <div class="input-group">
                                        <input type="number" step="any" name="caracteristica" id="iCar" class="form-control input-calculo" required placeholder="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-white border-left-0"><i class="fas fa-bolt text-warning"></i></span>
                                        </div>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.7rem;">Ingrese la potencia nominal unitaria</small>
                                </div>

                                <!-- Tipo y Unidad -->
                                <div class="col-md-2">
                                    <label class="small font-weight-bold text-dark">Tipo E.</label>
                                    <input type="text" name="tipo_energia" id="iTipo" class="form-control" list="listTipos" value="Eléctrica">
                                    <datalist id="listTipos">
                                        @foreach($tiposOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>
                                <div class="col-md-2">
                                    <label class="small font-weight-bold text-dark">Unidad</label>
                                    <input type="text" name="unidad_energia" id="iUnidad" class="form-control" list="listUnidades" value="W">
                                    <datalist id="listUnidades">
                                        @foreach($unidadesOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>
                            </div>

                            <!-- Fila de Cálculos Automáticos (Resaltada) -->
                            <div class="row form-group bg-white p-3 border rounded mx-1 mt-2 shadow-sm" style="border-left: 5px solid #36b9cc !important;">
                                <div class="col-md-3 text-center">
                                    <label class="small text-muted font-weight-bold mb-1">Cantidad</label>
                                    <input type="number" name="cantidad" id="iCant" class="form-control font-weight-bold text-center input-calculo" value="1" min="1">
                                </div>
                                <div class="col-md-3 text-center">
                                    <label class="small text-muted font-weight-bold mb-1">Hrs/Día</label>
                                    <input type="number" step="0.1" name="uso_diario" id="iDiario" class="form-control text-center input-calculo" placeholder="0">
                                </div>
                                
                                <!-- Resultados solo lectura -->
                                <div class="col-md-3">
                                    <label class="small text-info font-weight-bold mb-1">Total Energía Consumo</label>
                                    <input type="number" step="0.01" name="total_energia" id="iTotal" class="form-control text-right input-readonly-calc border-info" readonly>
                                    <small class="d-block text-right text-xs text-gray-500 mt-1">Fórmula: Caract * Hrs * Cant</small>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-success font-weight-bold mb-1">Consumo Mensual (Est)</label>
                                    <input type="number" step="0.01" name="consumo_mensual" id="iMes" class="form-control text-right input-readonly-calc border-success font-weight-bold text-success" readonly>
                                    <small class="d-block text-right text-xs text-gray-500 mt-1">Fórmula: Total * 24 / 1000</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 3: RESPONSABLES -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body py-3">
                            <h6 class="text-secondary font-weight-bold mb-3 border-bottom pb-2">Gestión y Responsables</h6>
                            <div class="row">
                                <div class="col-md-12 mb-3 text-center">
                                    <label class="d-block small font-weight-bold mb-2">Nivel de Prioridad:</label>
                                    <div class="btn-group btn-group-toggle shadow-sm" data-toggle="buttons">
                                        <label class="btn btn-outline-secondary" style="min-width: 120px;">
                                            <input type="radio" name="prioridad" value="no_requerida" id="p1"> No Requerida
                                        </label>
                                        <label class="btn btn-outline-warning active" style="min-width: 120px;">
                                            <input type="radio" name="prioridad" value="complementaria" id="p2" checked> Complementaria
                                        </label>
                                        <label class="btn btn-outline-danger" style="min-width: 120px;">
                                            <input type="radio" name="prioridad" value="indispensable" id="p3"> Indispensable
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Usuario Beneficiado (Datalist) -->
                                <div class="col-md-6">
                                    <label class="small font-weight-bold text-dark">Usuario / Beneficiado</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><i class="fas fa-user text-gray-400"></i></span></div>
                                        <input type="text" name="usuario_beneficiado" id="iUser" class="form-control" list="listUsuarios" placeholder="Seleccione o escriba...">
                                    </div>
                                    <datalist id="listUsuarios">
                                        @foreach($usuariosOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>

                                <!-- Responsable (Datalist Combinado) -->
                                <div class="col-md-6">
                                    <label class="small font-weight-bold text-dark">Responsable</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><i class="fas fa-user-shield text-gray-400"></i></span></div>
                                        <input type="text" name="responsable" id="iResp" class="form-control" list="listResponsables" placeholder="Seleccione del sistema o escriba...">
                                    </div>
                                    <datalist id="listResponsables">
                                        @foreach($responsablesOpt as $opt) <option value="{{ $opt }}"> @endforeach
                                    </datalist>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <label class="small font-weight-bold text-dark">Notas Adicionales</label>
                                    <textarea name="notas" id="iNotas" class="form-control" rows="2" placeholder="Observaciones sobre el estado del equipo..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-white border-top-0">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="fas fa-save mr-1"></i> Guardar Registro</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Inicializar input file custom de Bootstrap
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

    $(document).ready(function() { 
        $('.modal').appendTo("body");
        
        // --- CÁLCULOS AUTOMÁTICOS ---
        $('.input-calculo').on('input keyup change', function() {
            calcularConsumo();
        });
    });

    function calcularConsumo() {
        let caracteristica = parseFloat($('#iCar').val()) || 0;
        let horas = parseFloat($('#iDiario').val()) || 0;
        let cantidad = parseFloat($('#iCant').val()) || 0;

        let totalEnergia = caracteristica * horas * cantidad;
        let consumoMensual = (totalEnergia * 24) / 1000;

        $('#iTotal').val(totalEnergia.toFixed(2));
        $('#iMes').val(consumoMensual.toFixed(2));
    }

    function editarItem(item) {
        $('#modalTitle').html('<i class="fas fa-edit mr-2"></i> Editar Registro');
        $('#formInventario').attr('action', '/admin/inventario/' + item.id);
        $('#methodPut').html('<input type="hidden" name="_method" value="PUT">');

        $('#iLugar').val(item.lugar);
        $('#iSub').val(item.sub_area);
        $('#iUso').val(item.uso_energia);
        $('#iAct').val(item.actividad);
        $('#iEquipo').val(item.equipo);
        $('#iCar').val(item.caracteristica); 
        $('#iTipo').val(item.tipo_energia);
        $('#iUnidad').val(item.unidad_energia);
        $('#iCant').val(item.cantidad);
        $('#iDiario').val(item.uso_diario);
        $('#iUser').val(item.usuario_beneficiado);
        $('#iResp').val(item.responsable);
        $('#iNotas').val(item.notas);
        
        calcularConsumo();

        $('label.btn').removeClass('active');
        $('input[name="prioridad"][value="' + item.prioridad + '"]').prop('checked', true).parent('label').addClass('active');
        
        $('#modalCrear').modal('show');
    }

    $('#modalCrear').on('hidden.bs.modal', function () {
        $('#modalTitle').html('<i class="fas fa-plus mr-2"></i> Registro de Equipo');
        $('#formInventario').attr('action', "{{ route('inventario.store') }}");
        $('#methodPut').html('');
        $('#formInventario')[0].reset();
        $('#iTotal').val(''); 
        $('#iMes').val('');
        
        $('label.btn').removeClass('active');
        $('#p2').parent('label').addClass('active');
    });

    function confirmarBorrado(id) {
        if(confirm('¿Estás seguro de eliminar este registro del inventario?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush