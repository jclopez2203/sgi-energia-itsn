<!-- Path: resources/views/partials/topbar.blade.php -->
<nav class="navbar navbar-expand navbar-dark bg-itsn topbar static-top pl-0">
    
    <!-- BOTÓN HAMBURGUESA (Responsividad) -->
    <!-- Este botón solo es visible en móviles (d-md-none) y activa la sidebar -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars text-white fa-lg"></i>
    </button>

    <!-- Topbar Title -->
    <!-- Se cambió a d-none d-md-inline-block para ocultarlo en móviles y evitar saturación -->
    <div class="d-none d-md-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
        <span class="text-white font-weight-bold" style="font-size: 1.2rem; letter-spacing: 0.5px;">
            INSTITUTO TECNOLOGICO SUPERIOR DE NOCHISTLAN
        </span>
    </div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        
        <!-- Divider (Solo visible en escritorio) -->
        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-white small font-weight-bold">
                    {{ Auth::user()->name ?? 'Usuario Invitado' }}
                </span>
                <div class="rounded-circle bg-white text-dark d-flex justify-content-center align-items-center shadow-sm" style="width: 35px; height: 35px;">
                    <i class="fas fa-user"></i>
                </div>
            </a>
            
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                
                <a class="dropdown-item" href="{{ route('perfil') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Ver Perfil
                </a>
                
                <div class="dropdown-divider"></div>
                
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Cerrar Sesión
                </a>
            </div>
        </li>
    </ul>

</nav>

<!-- Logout Modal (Requerido para que funcione el botón Cerrar Sesión) -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel">¿Listo para salir?</h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Seleccione "Cerrar Sesión" a continuación si está listo para finalizar su sesión actual.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </div>
</div>