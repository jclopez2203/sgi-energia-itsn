<!-- Path: resources/views/admin/users/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')

<!-- Encabezado -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Control de Acceso y Usuarios</h1>
    <button type="button" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#modalCrearUsuario">
        <i class="fas fa-user-plus fa-sm text-white-50"></i> Nuevo Usuario
    </button>
</div>

<!-- Mensajes de Éxito/Error -->
@if(session('success'))
    <div class="alert alert-success border-left-success shadow-sm alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-left-danger shadow-sm alert-dismissible fade show" role="alert">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

<!-- Tabla de Usuarios -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Directorio de Usuarios Registrados</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="bg-light text-gray-700">
                    <tr>
                        <th class="pl-4">Usuario</th>
                        <th>Rol</th>
                        <th>Fecha Registro</th>
                        <th class="text-right pr-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-gradient-primary text-white d-flex justify-content-center align-items-center mr-3 shadow-sm" style="width: 40px; height: 40px;">
                                    <span class="font-weight-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <div class="font-weight-bold text-gray-800">{{ $user->name }}</div>
                                    <div class="small text-gray-500">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-primary px-2 py-1"><i class="fas fa-user-shield mr-1"></i> Administrador</span>
                            @else
                                <span class="badge badge-secondary px-2 py-1"><i class="fas fa-user mr-1"></i> Usuario</span>
                            @endif
                        </td>
                        <td class="text-gray-600 small">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td class="text-right pr-4">
                            <div class="btn-group" role="group">
                                <!-- Botón Editar -->
                                <button type="button" class="btn btn-sm btn-info shadow-sm" 
                                        data-toggle="modal" 
                                        data-target="#modalEditarUsuario{{ $user->id }}"
                                        title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <!-- Botón Eliminar (si no es uno mismo) -->
                                @if(auth()->id() !== $user->id)
                                <button type="button" class="btn btn-sm btn-danger shadow-sm" 
                                        data-toggle="modal" 
                                        data-target="#modalEliminarUsuario{{ $user->id }}"
                                        title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Paginación -->
        <div class="p-3 d-flex justify-content-center">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- BLOQUE DE MODALES (Edición y Eliminación) -->
@foreach($users as $user)
    <!-- Modal Editar -->
    <div class="modal fade" id="modalEditarUsuario{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Editar Usuario: {{ $user->name }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form action="{{ route('usuarios.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nombre Completo</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Correo (Institucional)</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Rol</label>
                            <select name="role" class="form-control">
                                <option value="usuario" {{ $user->role == 'usuario' ? 'selected' : '' }}>Usuario Estándar</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                        </div>
                        <hr>
                        <div class="form-group bg-light p-3 rounded border">
                            <label class="text-info font-weight-bold mb-2"><i class="fas fa-key mr-1"></i> Cambiar Contraseña (Opcional)</label>
                            <input type="password" name="password" class="form-control mb-2" placeholder="Nueva contraseña (min 8 caracteres)">
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar nueva contraseña">
                            <small class="text-muted d-block mt-1">Dejar estos campos vacíos si no deseas cambiar la contraseña actual.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info shadow">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar -->
    <div class="modal fade" id="modalEliminarUsuario{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <p class="font-weight-bold mb-1 text-gray-800">¿Está seguro de eliminar a {{ $user->name }}?</p>
                    <p class="text-muted small mb-0">Esta acción es irreversible y el usuario perderá el acceso inmediatamente.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger shadow">Sí, Eliminar Usuario</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Crear Usuario -->
<div class="modal fade" id="modalCrearUsuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Registrar Nuevo Usuario</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nombre Completo</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <input type="text" name="name" class="form-control" placeholder="Ej: Juan Pérez" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Correo Institucional</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                            <input type="email" name="email" class="form-control" placeholder="usuario@itsn.edu.mx" required>
                        </div>
                        <small class="text-muted">Debe terminar en @itsn.edu.mx</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Rol de Sistema</label>
                        <select name="role" class="form-control">
                            <option value="usuario">Usuario (Acceso Estándar)</option>
                            <option value="admin">Administrador (Control Total)</option>
                        </select>
                    </div>
                    <hr>
                    <div class="form-group bg-light p-3 rounded border">
                        <label class="font-weight-bold text-primary"><i class="fas fa-lock mr-1"></i> Contraseña Inicial</label>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Mínimo 8 caracteres" required>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar contraseña" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary shadow">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // SOLUCIÓN CRÍTICA PARA EL PROBLEMA DEL BACKDROP (PANTALLA OSCURA):
        // Mueve todos los modales (clase .modal) al final del elemento <body>.
        // Esto asegura que los modales estén fuera de cualquier contenedor con 
        // 'position: relative', 'overflow: hidden' o 'z-index' que cause conflictos.
        $('.modal').appendTo("body");
    });
</script>
@endpush