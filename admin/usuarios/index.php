<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/app/config.php");
include_once ($_SERVER['DOCUMENT_ROOT']) . "/adricell_Store/admin/layout/header.php";
include_once ($_SERVER['DOCUMENT_ROOT']) . "/adricell_Store/admin/layout/sidebar.php";
include_once ($_SERVER['DOCUMENT_ROOT']) . "/adricell_Store/app/controllers/usuarios/listado_de_usuarios.php";
?>

<?php
$contador_usuarios = 0;
$contador_roles = 0;
$contador_activos = 0; // Nueva variable para los activos

foreach ($usuarios as $usuario) {
    // Contador total (el que ya tenías)
    $contador_usuarios = $contador_usuarios + 1;
    $contador_roles = $contador_roles + 1;

    // Contador de activos
    // Nota: Asegúrate de que 'estado' sea el nombre de la columna en tu BD
    // y que 'ACTIVO' sea el valor que guardas (o 1, según tu lógica)
    if ($usuario['estado'] == '1') {
        $contador_activos = $contador_activos + 1;
    }
}


$meses_esp = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

?>


<main class="main-content">
    <?php include_once ($_SERVER['DOCUMENT_ROOT']) . "/adricell_Store/admin/layout/navbar.php";  // * el navbar o cabezera 
    ?>
    <div class="content-wrapper">

        <div class="container-fluid mb-20 flex-between">
            <div>
                <h2 style="font-size: 1.5rem;">Gestión de Usuarios</h2>
                <p class="text-muted" style="margin-bottom: 0;">Vista general del sistema</p>
            </div>
            <button class="btn-primary btn-sm">
                <a href="<?php echo APP_URL; ?>admin/usuarios/create.php"> <i class='bx bx-plus-circle'></i>
                    Nuevo Usuario</a>

            </button>
        </div>

        <div class="stats-row-mini">

            <a href="#" class="stat-card-mini">
                <div class="icon-box" style="background: linear-gradient(135deg, #9969f1, #ca7df8);">
                    <i class='bx bx-bookmark'></i>
                </div>
                <div class="info-box">
                    <h3><?php echo $contador_roles; ?></h3>
                    <p>Roles</p>
                </div>
            </a>

            <a href="#" class="stat-card-mini">
                <div class="icon-box" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <i class='bx bx-group'></i>
                </div>
                <div class="info-box">
                    <h3><?php echo $contador_usuarios; ?></h3>
                    <p>Total de Usuarios</p>
                </div>
            </a>

            <a href="#" class="stat-card-mini">
                <div class="icon-box" style="background: linear-gradient(135deg, #f6d365, #fda085);">
                    <i class='bx bx-layer'></i>
                </div>
                <div class="info-box">
                    <h3><?php echo $contador_activos; ?></h3>
                    <p>Usuarios Activos</p>
                </div>
            </a>

            <a href="#" class="stat-card-mini">
                <div class="icon-box" style="background: linear-gradient(135deg, #ff6b6b, #ff8e8e);">
                    <i class='bx bx-error-circle'></i>
                </div>
                <div class="info-box">
                    <h3>3</h3>
                    <p>Alertas</p>
                </div>
            </a>

        </div>

        <div class="card orders-card">

            <div class="card-header flex-between">
                <div class="flex-center" style="gap: 10px;">
                    <h3 class="card-title">Listado Completo</h3>
                    <span class="status-badge status-open" style="font-size: 14px;">
                        <?php
                        $contador_usuarios = 0;
                        foreach ($usuarios as $usuario) {
                            $contador_usuarios = $contador_usuarios + 1;
                        }

                        ?>
                        <?php echo $contador_usuarios; ?> </span>
                </div>

                <div class="table-actions">
                    <div class="export-tools" style="margin-right: 15px;">
                        <button class="btn-export pdf" title="Exportar a PDF"><i class='bx bxs-file-pdf'></i></button>
                        <button class="btn-export excel" title="Exportar a Excel"><i
                                class='bx bxs-spreadsheet'></i></button>
                    </div>
                    <select class="filter-select">
                        <option>Todos los Roles</option>
                        <?php foreach ($roles as $rol) { ?>
                            <option value="<?= $rol['id_rol']; ?>"><?= $rol['nombre_rol']; ?></option>
                        <?php } ?>
                    </select>
                    <select class="filter-select">
                        <option value="1">Solo Activos</option>
                        <option value="0">Inactivos</option>
                    </select>
                    <div class="search-sm">
                        <i class="bx bx-search"></i>
                        <input type="text" id="searchInput" placeholder="Buscar usuario..." />
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="check-cell">
                                <input type="checkbox" class="custom-check">
                            </th>
                            <th>ID</th>
                            <th>USUARIO</th>
                            <th>ROL</th>
                            <th>CELULAR</th>
                            <th>ESTADO</th>
                            <th>FECHA DE CREACION</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php
                        $contador_usuarios = 0;
                        foreach ($usuarios as $usuario) {
                            $id_usuario = $usuario['id_usuario'];
                            $contador_usuarios = $contador_usuarios + 1; ?>

                            <tr>
                                <td class="check-cell">
                                    <input type="checkbox" class="custom-check">
                                </td>
                                <td># <?php echo $usuario['id_usuario']; ?></td>
                                <td>
                                    <div class="user-profile-cell">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo $usuario['nombres']; ?>&background=6d5dfc&color=fff"
                                            alt="User" class="user-avatar">
                                        <div class="user-info">
                                            <span class="name"><?php echo $usuario['nombres']; ?></span>
                                            <span class="email"><?php echo $usuario['email']; ?></span>

                                        </div>
                                    </div>
                                </td>

                                <td><span style="font-weight: 600; color: var(--primary-color);"> <?php
                                                                                                    echo isset($usuario['nombre_rol']) ? $usuario['nombre_rol'] : '-';


                                                                                                    ?></span></td>
                                <td>
                                    <a href="https://wa.me/<?php echo $usuario['celular']; ?>" target="_blank"
                                        style="color: #25d366;">
                                        <i class='bx bxl-whatsapp'></i> <?php echo $usuario['celular']; ?>
                                    </a>
                                </td>

                                <td>
                                    <?php
                                    if ($usuario['estado'] == "1") { ?>
                                        <span class="status-badge status-open">Activo</span>
                                    <?php
                                    } else { ?>
                                        <span class="status-badge status-process">INACTIVO</span>
                                    <?php
                                    }
                                    ?>

                                </td>
                                <td>
                                    <i class='bx bx-calendar-event' style="color: #6d5dfc;"></i>
                                    <?php
                                    $fecha_db = strtotime($usuario['fyh_creacion']);
                                    echo date('d', $fecha_db) . " de " . $meses_esp[date('n', $fecha_db) - 1] . " de " . date('Y', $fecha_db);
                                    ?>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <button class="action-btn" title="Ver"> <a href="show.php?id=<?= $id_usuario; ?>"><i
                                                    class='bx bx-show'></i></a></button>
                                        <button class="action-btn" title="Editar"> <a
                                                href="edit.php?id=<?= $id_usuario; ?>"><i class='bx bx-edit'></i></a>
                                        </button>
                                        <form action="<?php echo APP_URL; ?>app/controllers/usuarios/delete.php"
                                            method="post">
                                            <input type="text" name="id_usuario" value="<?= $id_usuario; ?>" hidden>
                                            <button class="action-btn delete" type="submit" title="Eliminar"
                                                onclick="preguntar<?= $id_usuario; ?>(event, this);"><i
                                                    class='bx bx-trash'></i></button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php
                        }
                        ?>
                        <script>
                            function preguntar<?= $id_usuario; ?>(event, boton) {
                                // 1. Detenemos el envío automático
                                event.preventDefault();

                                Swal.fire({
                                    title: 'Eliminar registro',
                                    text: '¿Desea eliminar este registro?',
                                    icon: 'question',
                                    showDenyButton: true,
                                    confirmButtonText: 'Eliminar',
                                    confirmButtonColor: '#a5161d',
                                    denyButtonColor: '#270a0a',
                                    denyButtonText: 'Cancelar',
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // 2. Buscamos el formulario padre del botón presionado
                                        // Usamos .submit() directamente sobre el elemento DOM del formulario
                                        const formulario = boton.closest('form');
                                        if (formulario) {
                                            formulario.submit();
                                        }
                                    }
                                });
                            }
                        </script>
                    </tbody>
                </table>
            </div>

            <div class="card-footer flex-between">
                <div class="table-info" id="tableInfo">
                    Mostrando <span>1 - 3</span> de <span>120</span> usuarios
                </div>
                <div class="pagination" id="paginationContainer">
                    <button class="page-btn" disabled><i class='bx bx-chevron-left'></i></button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <span class="page-dots">...</span>
                    <button class="page-btn">40</button>
                    <button class="page-btn"><i class='bx bx-chevron-right'></i></button>
                </div>
            </div>
        </div>

        <section class="bottom-row animate__animated animate__fadeInUp mt-4">
            <div class="card activities-card">
                <h3>Historial de Conexiones</h3>
                <p class="text-muted" style="font-size: 0.8rem; margin-bottom: 15px;">Últimos accesos al sistema</p>
                <div class="activity-list">
                    <div class="activity-item">
                        <span class="act-time">Justo ahora</span>
                        <div class="act-icon bg-blue"><i class="bx bx-log-in-circle"></i></div>
                        <div class="act-info">
                            <h4>Sesión Iniciada</h4>
                            <p>Álvaro Patiño accedió desde Barquisimeto</p>
                        </div>
                    </div>

                    <div class="activity-item">
                        <span class="act-time">45m</span>
                        <div class="act-icon bg-purple"><i class="bx bx-desktop"></i></div>
                        <div class="act-info">
                            <h4>Nueva IP Detectada</h4>
                            <p>Usuario "Vendedor_01" desde PC-Local</p>
                        </div>
                    </div>

                    <div class="activity-item">
                        <span class="act-time">2h</span>
                        <div class="act-icon bg-red"><i class="bx bx-log-out-circle"></i></div>
                        <div class="act-info">
                            <h4>Cierre de Sesión</h4>
                            <p>Administrador finalizó jornada</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card orders-card">
                <div class="card-header flex-between">
                    <div>
                        <h3>Usuarios Online</h3>
                        <p class="text-muted">Personal operando en tiempo real</p>
                    </div>
                    <div class="table-actions">
                        <span class="status-badge status-open"
                            style="background: #25d36620; color: #25d366; border: none;">
                            <i class='bx bxs-circle animate__animated animate__flash animate__infinite'
                                style="font-size: 8px; margin-right: 5px;"></i>
                            4 Activos
                        </span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>USUARIO</th>
                                <th>ROL</th>
                                <th>DISPOSITIVO</th>
                                <th>TIEMPO ACTIVO</th>
                                <th>ESTADO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-profile-cell"
                                        style="display: flex; align-items: center; gap: 10px;">
                                        <img src="https://ui-avatars.com/api/?name=Alvaro+Patiño&background=6d5dfc&color=fff"
                                            class="user-avatar" style="width: 30px; height: 30px; border-radius: 50%;">
                                        <span>Alvaro Patiño</span>
                                    </div>
                                </td>
                                <td><span class="text-muted">Administrador</span></td>
                                <td><i class='bx bx-laptop'></i> Chrome / Win 11</td>
                                <td>12 min</td>
                                <td>
                                    <span class="status-badge status-open">En línea</span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="user-profile-cell"
                                        style="display: flex; align-items: center; gap: 10px;">
                                        <img src="https://ui-avatars.com/api/?name=Maria+Gomez&background=00f2fe&color=fff"
                                            class="user-avatar" style="width: 30px; height: 30px; border-radius: 50%;">
                                        <span>Maria Gomez</span>
                                    </div>
                                </td>
                                <td><span class="text-muted">Vendedor</span></td>
                                <td><i class='bx bx-mobile-alt'></i> Android App</td>
                                <td>45 min</td>
                                <td>
                                    <span class="status-badge status-open">En línea</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>


    </div>

</main>

<?php
include_once ($_SERVER['DOCUMENT_ROOT']) . "/adricell_Store/admin/layout/footer.php"; // * FOOTER CON TODOS LOS SCRIPTS NECESARIOS
?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/layout/mensaje.php"); ?>