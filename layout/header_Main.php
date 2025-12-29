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
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>ADRICELL | Tu Conexión de Calidad</title>
    <meta name="description"
        content="Venta de celulares de confianza en Venezuela. Encuentra smartphones de alta gama y económicos con envío nacional seguro." />
    <meta name="keywords"
        content="celulares, venezuela, smartphone, tecno, infinix, samsung, xiaomi, venta de celulares" />
    <meta name="author" content="Álvaro Patiño" />
    <meta name="robots" content="index, follow" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="ADRICELL - Venta de Celulares" />
    <meta property="og:description" content="Encuentra el móvil perfecto con envío seguro a toda Venezuela." />
    <meta property="og:image" content="./assets/img/logo.jpg" />
    <meta property="og:url" content="https://tu-dominio.com" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="ADRICELL - Celulares y Tecnología" />
    <meta name="twitter:description" content="Tu tienda de confianza para comprar celulares en Venezuela." />
    <meta name="twitter:image" content="./assets/img/logo.jpg" />

    <link rel="icon" type="image/x-icon" href="./assets/img/logo.jpg" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="<?php echo APP_URL ?>public/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />

    <link rel="stylesheet" href="<?php echo APP_URL ?>public/css/style_public.css" />
</head>