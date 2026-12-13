<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema de Gestión Energética ITSN">
    <meta name="author" content="ITSN">
    
    <!-- ETIQUETAS ANTI-CACHÉ (Reforzadas) -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>ITSN Energia - Acceso</title>

    <!-- Fuentes e Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">

    <!-- Estilos SB Admin 2 -->
    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            /* Fondo oscuro profundo */
            background-color: #0d1626;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
        }

        /* Tarjeta más ancha para soportar elementos grandes */
        .card-auth {
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            background: #ffffff;
            width: 100%;
            max-width: 600px; /* Aumentado a 600px */
            margin: 0 auto;
        }

        /* Títulos masivos */
        h1.h4 {
            font-size: 2.5rem; /* Muy grande */
            letter-spacing: -1px;
            color: #1a2a44;
            font-weight: 800 !important;
        }
        
        .subtitle-text {
            font-size: 1rem;
            letter-spacing: 3px;
            font-weight: 700;
        }

        /* Labels muy legibles */
        label {
            font-size: 1.2rem;
            font-weight: 700;
            color: #4e5d78;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* INPUTS GIGANTES */
        .form-control-user {
            border-radius: 12px !important;
            padding: 2.2rem 1.5rem; /* Altura considerable */
            font-size: 1.5rem; /* Texto muy grande */
            border: 3px solid #f1f3f8; /* Borde más grueso */
            background-color: #f8f9fc;
            height: auto;
            color: #2e384d;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .form-control-user:focus {
            border-color: #4e73df;
            background-color: #fff;
            box-shadow: 0 0 0 5px rgba(78, 115, 223, 0.1); /* Glow sutil pero visible */
        }
        
        .form-control-user::placeholder {
            color: #b0b3c1;
            font-weight: 400;
            font-size: 1.4rem;
        }

        /* BOTÓN GIGANTE */
        .btn-user {
            font-size: 1.5rem;
            font-weight: 800;
            padding: 1.2rem 2rem;
            border-radius: 12px !important;
            letter-spacing: 0.5px;
            transition: transform 0.2s, box-shadow 0.2s;
            text-transform: uppercase;
        }
        
        .btn-user:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(78, 115, 223, 0.4) !important;
        }

        .custom-control-label {
            font-size: 1.1rem; 
            padding-top: 4px;
            cursor: pointer;
            font-weight: 600;
        }

        .custom-control-input:checked ~ .custom-control-label::before {
            border-color: #4e73df;
            background-color: #4e73df;
            transform: scale(1.1);
        }

        .small {
            font-size: 1.1rem;
        }
        
        /* Más espacio vertical */
        .form-group {
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9 d-flex justify-content-center">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/js/sb-admin-2.min.js"></script>

    <!-- SCRIPT MEJORADO: TRANSICIÓN ELEGANTE -->
    <script>
        window.addEventListener("pageshow", function (event) {
            var historyTraversal = event.persisted || 
                                   (typeof window.performance != "undefined" && 
                                    window.performance.navigation.type === 2);
            
            if (historyTraversal) {
                // Reemplazamos todo el contenido visual con una pantalla de carga
                // que usa el mismo color de fondo (#0d1626) y estilo.
                document.body.innerHTML = `
                    <div style="
                        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                        background-color: #0d1626;
                        display: flex; flex-direction: column;
                        align-items: center; justify-content: center;
                        z-index: 9999;">
                        
                        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        
                        <h3 style="color: white; margin-top: 20px; font-family: 'Nunito', sans-serif; font-weight: 700;">
                            Validando sesión...
                        </h3>
                    </div>
                `;
                
                // Recargamos para redirigir al dashboard
                window.location.reload();
            }
        });
    </script>

</body>
</html>