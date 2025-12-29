<?php

session_start();
// Si existe una sesión activa y el usuario está en la parte pública
if (isset($_SESSION['sesion_email'])) {
    // Destruimos la sesión inmediatamente
    session_unset();
    session_destroy();

    // Opcional: Redirigir a la misma página para limpiar los datos de sesión del navegador
    header('Location: index.php');
    exit();
}

include("../app/config.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME ?></title>

    <link rel="stylesheet" href="<?php echo APP_URL ?>public/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            /* Usa el fondo definido en tu CSS principal */
            background-color: var(--bg-body);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        /* Contenedor tipo "Tarjeta Grande" como en la foto */
        .split-login-container {
            display: flex;
            width: 1000px;
            max-width: 95%;
            height: 650px;
            /* Altura fija para el efecto de la foto */
            background: #fff;
            /* Fondo blanco para el formulario */
            border-radius: 30px;
            /* Bordes muy redondeados */
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            /* Sombra suave y amplia */
            overflow: hidden;
        }

        /* --- LADO IZQUIERDO (Visual) --- */
        .login-visual-side {
            width: 45%;
            background-color: var(--primary-color);
            /* Usa tu color principal */
            /* Opcional: Un gradiente sutil usando tu mismo color */
            background-image: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark, #000) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: #fff;
            position: relative;
        }

        .visual-content img {
            max-width: 80%;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
        }

        .visual-text h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        /* --- LADO DERECHO (Formulario) --- */
        .login-form-side {
            width: 55%;
            padding: 50px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .login-header h3 {
            color: var(--text-main, #333);
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--text-muted, #888);
            font-size: 0.95rem;
        }

        /* Inputs estilizados como la imagen (Label fuera) */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: var(--text-main, #333);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .custom-input {
            width: 100%;
            padding: 15px;
            border: 1px solid #e1e1e1;
            /* Borde sutil */
            border-radius: 12px;
            font-size: 1rem;
            color: var(--text-main, #333);
            background: #fff;
            transition: all 0.3s ease;
        }

        .custom-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb, 0, 0, 0), 0.1);
        }

        /* Botón Principal */
        .btn-login-main {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 50px;
            /* Botón píldora como en la imagen */
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }

        .btn-login-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            /* filter: brightness(1.1); Opcional para aclarar */
        }

        /* Enlace volver */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: var(--text-muted, #888);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--primary-color);
        }

        /* Responsividad para móviles */
        @media (max-width: 768px) {
            .split-login-container {
                flex-direction: column;
                height: auto;
                width: 90%;
            }

            .login-visual-side {
                display: none;
                /* Ocultamos la imagen en móvil o la hacemos pequeña */
            }

            .login-form-side {
                width: 100%;
                padding: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="split-login-container">

        <div class="login-visual-side">
            <div class="visual-content">
                <i class="fas fa-chart-pie fa-5x" style="color: rgba(255,255,255,0.8);"></i>
            </div>
            <div class="visual-text text-center mt-4">
                <h2><?php echo APP_NAME ?></h2>
                <p style="opacity: 0.8;">Bienvenido a tu panel de control</p>
            </div>
        </div>

        <div class="login-form-side">
            <div class="login-header">
                <h3>¡Hola de nuevo!</h3>
                <p>Ingresa tus credenciales para acceder</p>
            </div>

            <form action="controller-login.php" method="post">

                <div class="form-group">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="custom-input" placeholder="nombre@empresa.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <div style="position: relative;">
                        <input type="password" name="password" class="custom-input" placeholder="••••••••" required>
                        <i class="fas fa-eye"
                            style="position: absolute; right: 15px; top: 18px; color: #ccc; cursor: pointer;"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login-main">
                    Ingresar
                </button>
            </form>

            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Volver al inicio
            </a>

            <?php
            // LÓGICA DE MENSAJE SWEETALERT (INTACTA)
            if (isset($_SESSION['mensaje'])) {
                $mensaje = $_SESSION['mensaje'];
            ?>
                <script>
                    Swal.fire({
                        icon: "error",
                        title: "Error de acceso",
                        text: "<?= $mensaje; ?>",
                        confirmButtonColor: "var(--primary-color)", // Usa tu variable
                        confirmButtonText: "Intentar de nuevo"
                    });
                </script>
            <?php
                unset($_SESSION['mensaje']);
            }
            ?>
        </div>
    </div>

    <script src="<?php echo APP_URL ?>public/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo APP_URL ?>public/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/layout/mensaje.php"); ?>

</body>

</html>