<?php
session_start();

// 1. Obtener la ruta actual para validar
$current_path = $_SERVER['REQUEST_URI'];

// 2. Si el usuario intenta acceder a algo que NO sea /admin/ pero tiene sesión activa
// O simplemente queremos que al salir de la carpeta admin se borre todo:
if (isset($_SESSION['sesion_email'])) {

    // Validamos si la URL NO contiene "admin"
    if (strpos($current_path, '/admin') === false) {
        // Si salió de la ruta admin, destruimos sesión y mandamos al login
        session_destroy();
        header('Location:' . APP_URL . "/login");
        exit();
    }

    $email_sesion = $_SESSION['sesion_email'];

    // MEJORA DE SEGURIDAD: Usamos parámetros en lugar de variables directas
    $query_sesion = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND estado = '1'");
    $query_sesion->execute(['email' => $email_sesion]);

    $datos_sesion_usuarios = $query_sesion->fetchAll(PDO::FETCH_ASSOC);

    if ($datos_sesion_usuarios) {
        foreach ($datos_sesion_usuarios as $datos_sesion_usuario) {
            $nombre_sesion_usuario = $datos_sesion_usuario['nombres'];
        }
    } else {
        // Si el usuario ya no existe o está inactivo
        session_destroy();
        header('Location:' . APP_URL . "/login");
        exit();
    }
} else {
    // Si no hay sesión, al login
    header('Location:' . APP_URL . "/login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Robust Dashboard | Álvaro Patiño</title>
    <link rel="icon" href="img/favicon.png" type="image/png" />

    <link rel="apple-touch-icon" href="img/apple-touch-icon.png" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="<?php echo APP_URL ?>public/css/style.css" />
</head>

<body>
    <div class="overlay" id="overlay"></div>

    <div class="dashboard-container">