<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/app/config.php");

// 1. Captura de datos
$nombres = $_POST['nombres'];
$rol_id = $_POST['rol_id'];
$email = $_POST['email'];
$password = $_POST['password'];
$password_repet = $_POST['password_repeat'];
$celular = $_POST['celular'];
$descrip = $_POST['descripcion'];

$pagina_anterior = $_SERVER['HTTP_REFERER'];
$pagina_exito = APP_URL . "/admin/usuarios";

// 2. Comprobación de contraseñas
if ($password == $password_repet) {

    // --- 2.1 CIFRADO CON PASSWORD_HASH ---
    // PASSWORD_DEFAULT usará el algoritmo más fuerte disponible (actualmente Bcrypt)
    $password_encriptada = password_hash($password, PASSWORD_DEFAULT);

    // 2.2 Sentencia SQL incluyendo todas las columnas
    $sentencia = $pdo->prepare('INSERT INTO usuarios
        (nombres, rol_id, email, password, celular, descripcion, fyh_creacion, estado)
        VALUES (:nombres, :rol_id, :email, :password, :celular, :descripcion, :fyh_creacion, :estado)');

    // 2.3 Vinculación de TODOS los parámetros
    $sentencia->bindParam(':nombres', $nombres);
    $sentencia->bindParam(':rol_id', $rol_id);
    $sentencia->bindParam(':email', $email);
    $sentencia->bindParam(':password', $password_encriptada); // <--- Guardamos la versión cifrada
    $sentencia->bindParam(':celular', $celular);
    $sentencia->bindParam(':descripcion', $descrip);
    $sentencia->bindParam(':fyh_creacion', $fecha_Hora); // Verifica si en config.php es $fechaHora o $fecha_Hora
    $sentencia->bindParam(':estado', $estado_de_registro);

    try {
        if ($sentencia->execute()) {
            session_start();
            $_SESSION['mensaje'] = "Usuario registrado correctamente.";
            $_SESSION['icono'] = "success";
            header('Location:' . $pagina_exito);
            exit();
        }
    } catch (Exception $exception) {
        session_start();
        $_SESSION['mensaje'] = "Error: El email ya existe o problema de base de datos.";
        $_SESSION['icono'] = "error";
        header('Location:' . $pagina_anterior);
        exit();
    }
} else {
    session_start();
    $_SESSION['mensaje'] = "Las contraseñas introducidas no son iguales";
    $_SESSION['icono'] = "error";
    header('Location:' . $pagina_anterior);
    exit();
}
