<!-- Path: resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>ITSN Energia - @yield('title')</title>

    <!-- Fuentes e Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Estilos SB Admin 2 (CDN) -->
    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* --- ESTILOS PERSONALIZADOS ITSN --- */
        :root {
            --itsn-dark: #0d1626; /* Azul oscuro institucional */
            --itsn-card-bg: #ffffff;
        }

        /* --- FIXED LAYOUT CONFIG (NUEVO) --- */
        /* 1. Bloquear scroll del navegador */
        html, body {
            height: 100%;
            overflow: hidden; 
            font-family: 'Nunito', sans-serif;
            background-color: #e2e8f0;
        }

        /* 2. Contenedor principal ocupa toda la pantalla */
        #wrapper {
            height: 100vh;
            overflow: hidden;
            display: flex;
        }

        /* 3. Sidebar estática con su propio scroll si es necesario */
        .sidebar {
            height: 100%;
            overflow-y: auto; 
            z-index: 1;
        }
        /* Ocultar barra de scroll de sidebar para limpieza visual */
        .sidebar::-webkit-scrollbar { width: 0; background: transparent; }
        .sidebar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Override Sidebar Color */
        .bg-gradient-itsn {
            background-color: var(--itsn-dark);
            background-image: none;
        }

        /* Sidebar Links Active State */
        .sidebar .nav-item.active .nav-link {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
            margin: 0 10px;
            width: auto;
        }

        /* 4. Wrapper de contenido: Aquí es donde ocurre el scroll principal */
        #content-wrapper {
            background-color: var(--itsn-dark) !important;
            height: 100%;
            overflow-y: auto; /* Scroll vertical habilitado */
            position: relative;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* 5. Topbar Pegajosa */
        .topbar.bg-itsn {
            background-color: var(--itsn-dark);
            position: sticky; /* Se pega al techo del #content-wrapper */
            top: 0;
            z-index: 1000; /* Por encima del contenido al scrollear */
            width: 100%;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15)!important; /* Sombra para separar visualmente */
        }

        /* The Main White Card Container */
        .main-rounded-card {
            border-radius: 25px;
            min-height: 85vh;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            position: relative;
            z-index: 10;
        }

        /* Custom Tabs */
        .nav-tabs .nav-link {
            font-weight: 700;
            color: #858796;
            border: none;
            border-bottom: 3px solid transparent;
        }
        .nav-tabs .nav-link.active {
            color: #4e73df;
            border-bottom: 3px solid #4e73df;
        }
    </style>
    
    @stack('styles')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('partials.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('partials.topbar')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid pb-4 px-4">
                    <!-- The White Area -->
                    <div class="card main-rounded-card p-4">
                        @yield('content')
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/js/sb-admin-2.min.js"></script>
    
    @stack('scripts')

</body>
</html>