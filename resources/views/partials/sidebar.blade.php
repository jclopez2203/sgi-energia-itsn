<ul class="navbar-nav bg-gradient-itsn sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- ========================================================= -->
    <!-- CABECERA DEL SIDEBAR (Con botón de cerrar para móvil) -->
    <!-- ========================================================= -->
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
        <!-- Logo y Texto -->
        <a class="d-flex align-items-center justify-content-center text-decoration-none text-white w-100" href="{{ route('dashboard') }}">
            <div class="sidebar-brand-icon">
                <i class="fas fa-university fa-lg"></i>
            </div>
            <div class="sidebar-brand-text mx-3">ITSN Energia</div>
        </a>

        <!-- BOTÓN CERRAR (Solo visible en Móvil) -->
        <button id="mobileCloseBtn" class="btn btn-link d-md-none text-white-50 p-2 mr-2" style="position: absolute; right: 0;">
            <i class="fas fa-times fa-lg"></i>
        </button>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider my-0 mb-3">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Heading -->
    <div class="sidebar-heading">
        Gestión Energética
    </div>

    <!-- Nav Item - Linea Base Menu -->
    <li class="nav-item {{ request()->routeIs('linea_base.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('linea_base.*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseLineaBase"
            aria-expanded="{{ request()->routeIs('linea_base.*') ? 'true' : 'false' }}" aria-controls="collapseLineaBase">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Linea Base Energética</span>
        </a>
        <div id="collapseLineaBase" class="collapse {{ request()->routeIs('linea_base.*') ? 'show' : '' }}"
            aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Modelos y Análisis:</h6>
                <a class="collapse-item {{ request()->routeIs('linea_base.estatico') ? 'active' : '' }}" 
                   href="{{ route('linea_base.estatico') }}">Modelo Estático</a>
                <a class="collapse-item {{ request()->routeIs('linea_base.winter') ? 'active' : '' }}" 
                   href="{{ route('linea_base.winter') }}">Modelo Winter</a>
                <a class="collapse-item {{ request()->routeIs('linea_base.analisis') ? 'active' : '' }}" 
                   href="{{ route('linea_base.analisis') }}">Análisis Winter</a>
                
                <!-- SOLO ADMINISTRADORES PUEDEN VER ESTO -->
                @if(auth()->user() && auth()->user()->role === 'admin')
                    <div class="collapse-divider"></div>
                    <h6 class="collapse-header text-danger">Administración:</h6>
                    <a class="collapse-item {{ request()->routeIs('linea_base.datos') ? 'active' : '' }}" 
                       href="{{ route('linea_base.datos') }}">
                       <i class="fas fa-plus-circle mr-1"></i> Agregar Datos
                    </a>
                @endif
            </div>
        </div>
    </li>

    <!-- Nav Item - Seguimiento y Desempeño -->
    <li class="nav-item {{ request()->routeIs('seguimiento.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('seguimiento.index') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Seguimiento y Desempeño</span>
        </a>
    </li>

    <!-- Nav Item - Inventario -->
    <li class="nav-item {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('inventario.index') }}">
            <i class="fas fa-fw fa-box"></i>
            <span>Inventario</span>
        </a>
    </li>

    <!-- Nav Item - Metas y Acciones (NUEVO) -->
    <li class="nav-item {{ request()->routeIs('metas.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('metas.index') }}">
            <i class="fas fa-fw fa-bullseye"></i>
            <span>Metas Energéticas</span>
        </a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Administración
    </div>

    <!-- Nav Item - Gestión de Usuarios (SOLO ADMIN) -->
    @if(auth()->user() && auth()->user()->role === 'admin')
    <li class="nav-item {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('usuarios.index') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Gestión de Usuarios</span>
        </a>
    </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) - OCULTO EN MÓVIL PARA LIMPIEZA -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>

<!-- ========================================================= -->
<!-- LÓGICA RESPONSIVA PRO (ESTÉTICA APP NATIVA) -->
<!-- ========================================================= -->

<!-- Fondo oscuro (Backdrop) -->
<div id="mobile-sidebar-backdrop" class="sidebar-backdrop d-md-none"></div>

<style>
/* Solo aplica en pantallas móviles (< 768px) */
@media (max-width: 768px) {
    
    /* FUERZA BRUTA: Override de estilos del layout admin */
    #wrapper .sidebar {
        /* Posición y Dimensiones */
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        height: 100vh !important;
        width: 17rem !important; /* Un poco más ancho para elegancia */
        max-width: 80vw !important; /* Límite de seguridad */
        
        /* Capas y Visual */
        z-index: 2000 !important;
        background-color: #0d1626 !important;
        background-image: linear-gradient(180deg, #0d1626 0%, #1a2a44 100%) !important;
        box-shadow: none; /* La sombra la ponemos al activarse */
        
        /* Estado Inicial (Oculto) */
        transform: translate3d(-100%, 0, 0) !important;
        transition: transform 0.35s cubic-bezier(0.2, 0.8, 0.2, 1) !important; /* Animación "Elastic" suave */
        
        display: block !important;
        overflow-y: auto !important;
        margin: 0 !important;
        border-right: 1px solid rgba(255,255,255,0.05); /* Borde sutil */
    }

    /* Estado Activo (Visible) */
    body.sidebar-toggled #wrapper .sidebar {
        transform: translate3d(0, 0, 0) !important;
        box-shadow: 10px 0 50px rgba(0,0,0,0.5) !important; /* Sombra profunda profesional */
    }
    
    /* Evitar que la sidebar se encoja si la plantilla agrega clases extra */
    #wrapper .sidebar.toggled {
        width: 17rem !important;
        overflow: visible !important;
    }
    
    /* Ocultar el botón redondo inferior en móvil, ya tenemos la X arriba */
    #wrapper .sidebar #sidebarToggle {
        display: none !important;
    }

    /* --- NUEVO: ÍTEMS DE MENÚ FULL WIDTH (BORDE A BORDE) --- 
       Esto sobrescribe el estilo de "botón flotante" de la versión escritorio
       para que en móvil ocupen todo el ancho y se vean más limpios.
    */
    #wrapper .sidebar .nav-item .nav-link {
        width: 100% !important;
        margin: 0 !important;
        border-radius: 0 !important;
        padding: 1rem 1.5rem !important; /* Más área táctil */
    }

    #wrapper .sidebar .nav-item.active .nav-link {
        width: 100% !important;
        margin: 0 !important;
        border-radius: 0 !important;
        background-color: rgba(255,255,255,0.1) !important;
        border-left: 4px solid #4e73df; /* Indicador lateral de activo */
    }
    
    /* Ajuste para los submenús (collapse) */
    #wrapper .sidebar .collapse-inner {
        margin: 0 1rem !important; /* Un poco de margen interno para los submenús */
    }

    /* Backdrop (Fondo Oscuro) */
    .sidebar-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 1040;
        display: none;
        backdrop-filter: blur(4px); /* Blur más intenso para enfoque */
        transition: opacity 0.3s ease;
    }

    body.sidebar-toggled .sidebar-backdrop {
        display: block;
        animation: fadeIn 0.3s;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    const closeBtn = document.getElementById('mobileCloseBtn');
    const body = document.body;
    
    // Función unificada para cerrar el menú
    const closeSidebar = () => {
        const toggleBtn = document.getElementById('sidebarToggleTop');
        if(toggleBtn) {
            toggleBtn.click(); // Usamos el trigger nativo para mantener consistencia
        } else {
            body.classList.remove('sidebar-toggled'); // Fallback
        }
    };

    // Observer para manejar la visibilidad del backdrop
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === "class") {
                if (body.classList.contains('sidebar-toggled')) {
                    backdrop.style.display = 'block';
                    body.style.overflow = 'hidden'; // Bloquear scroll del fondo
                } else {
                    backdrop.style.display = 'none';
                    body.style.overflow = ''; // Restaurar scroll
                }
            }
        });
    });

    observer.observe(body, { attributes: true });

    // Eventos de cierre
    backdrop.addEventListener('click', closeSidebar);
    if(closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }
});
</script>