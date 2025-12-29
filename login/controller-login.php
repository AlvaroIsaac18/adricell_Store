<?php

/**
 * @file controller-login.php
 * @brief Controlador encargado de procesar la autenticación de usuarios.
 */

// -----------------------------------------------------------------------------
// 1. INCLUSIÓN DE CONFIGURACIÓN
// -----------------------------------------------------------------------------

/**
 * Incluye el archivo de configuración para acceder a $pdo y APP_URL.
 */
include('../app/config.php');


// -----------------------------------------------------------------------------
// 2. CAPTURA DE DATOS DEL FORMULARIO
// -----------------------------------------------------------------------------

$email = $_POST['email'];
$password = $_POST['password'];


// -----------------------------------------------------------------------------
// 3. CONSULTA A LA BASE DE DATOS
// -----------------------------------------------------------------------------

/**
 * Nota de seguridad: Se recomienda usar sentencias preparadas (:email) 
 * para evitar inyecciones SQL.
 */
$sql = "SELECT * FROM usuarios WHERE email = '$email' AND estado = '1' ";
$query = $pdo->prepare($sql);
$query->execute();

/**
 * @var array $usuarios Almacena los resultados de la consulta.
 */
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);


// -----------------------------------------------------------------------------
// 4. VERIFICACIÓN Y AUTENTICACIÓN
// -----------------------------------------------------------------------------

$contador = 0;
$password_tabla = "";
$nombres_tabla = ""; // Variable para capturar el nombre del usuario

foreach ($usuarios as $usuario) {
    // Almacenamos los datos necesarios de la fila encontrada
    $password_tabla = $usuario['password'];
    $nombres_tabla = $usuario['nombres'];
    $contador = $contador + 1;
}


// -----------------------------------------------------------------------------
// 5. LÓGICA DE RESPUESTA
// -----------------------------------------------------------------------------

if (($contador > 0) && (password_verify($password, $password_tabla))) {

    // Iniciamos la sesión
    session_start();

    // Datos para las alertas de SweetAlert2
    $_SESSION['mensaje'] = "Bienvenido al sistema";
    $_SESSION['icono'] = "success";

    /**
     * Guardamos el email y el nombre en la sesión.
     * Esto permitirá mostrar el nombre real en el Sidebar (aside.php).
     */
    $_SESSION['sesion_email'] = $email;
    $_SESSION['sesion_nombres'] = $nombres_tabla;

    // Redirigimos al Dashboard
    header('Location:' . APP_URL . "/admin");
} else {
    // Si falla, iniciamos sesión para mandar el mensaje de error
    session_start();

    $_SESSION['mensaje'] = "Los datos introducidos son incorrectos, vuelva a intentarlo";
    $_SESSION['icono'] = "error";

    // Redirigimos de vuelta al login
    header('Location:' . APP_URL . "/login");
}
