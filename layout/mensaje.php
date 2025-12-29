<?php

/** Created by PhpStorm. . .*/

if (isset($_SESSION['mensaje']) && isset($_SESSION['icono'])) {

    $mensaje = $_SESSION['mensaje'];
    $icono = $_SESSION['icono'];

?>
    <script>
        Swal.fire({
            position: "top-end",
            icon: "<?php echo $icono; ?>",
            title: "<?php echo $mensaje; ?>",
            showConfirmButton: false,
            timer: 4000
        });
    </script>
<?php

    // Después de mostrar el mensaje, se eliminan las variables de sesión para que no se muestren de nuevo al recargar.
    unset($_SESSION['mensaje']);
    unset($_SESSION['icono']);
}
?>