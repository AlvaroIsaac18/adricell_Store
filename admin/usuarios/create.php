<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/app/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/admin/layout/header.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/admin/layout/sidebar.php");
include($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/app/controllers/usuarios/listado_de_usuarios.php");
?>

<main class="main-content">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/admin/layout/navbar.php"); ?>

    <div class="content-wrapper">

        <div class="container-fluid mb-20">
            <h2 style="font-size: 1.75rem; color: var(--text-main);">Creación de Nuevo Usuario</h2>
            <p class="text-muted">Complete la información detallada para registrar un nuevo acceso al sistema.</p>
        </div>

        <div class="card custom-form-container">

            <div class="card-header flex-between cursor-pointer" data-widget="collapse">
                <div class="header-title-group">
                    <i class='bx bx-user-plus icon-title'></i>
                    <h4 class="card-title">Datos del Usuario</h4>
                </div>

                <div class="card-tools">
                    <button type="button" class="action-btn">
                        <i class='bx bx-minus'></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <form action="<?php echo APP_URL; ?>app/controllers/usuarios/create.php" method="post"
                    autocomplete="on">

                    <div class="form-grid-3">

                        <div class="form-group">
                            <label for="rol" class="form-label">Rol del Sistema <span
                                    class="text-danger">*</span></label>
                            <div class="input-group-append">
                                <div class="input-icon"><i class='bx bx-shield-quarter'></i></div>
                                <select name="rol_id" id="rol" class="form-control" required>
                                    <option value="" disabled selected>Seleccione...</option>
                                    <option value="1">ADMINISTRADOR</option>
                                    <option value="2">USUARIO</option>
                                    <option value="3">VENDEDOR</option>
                                </select>
                                <a href="<?php echo APP_URL; ?>app/controllers/roles/create.php" class="btn-append"
                                    title="Crear nuevo rol">
                                    <i class='bx bx-plus'></i>
                                </a>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nombres" class="form-label">Nombres Completos <span
                                    class="text-danger">*</span></label>
                            <div class="input-wrapper">
                                <i class='bx bx-user input-icon-inner'></i>
                                <input type="text" name="nombres" id="nombres" class="form-control pl-icon"
                                    placeholder="Ej. Juan Pérez" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="celular" class="form-label">Celular / Móvil</label>
                            <div class="input-wrapper">
                                <i class='bx bx-mobile-alt input-icon-inner'></i>
                                <input type="tel" name="celular" id="celular" class="form-control pl-icon"
                                    placeholder="+58 412..." pattern="[0-9\+\-\s]{8,15}">
                            </div>
                        </div>
                    </div>

                    <div class="form-grid-3 mt-3">

                        <div class="form-group">
                            <label for="email" class="form-label">Correo Electrónico <span
                                    class="text-danger">*</span></label>
                            <div class="input-wrapper">
                                <i class='bx bx-envelope input-icon-inner'></i>
                                <input type="email" name="email" id="email" class="form-control pl-icon"
                                    placeholder="usuario@empresa.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Contraseña <span
                                    class="text-danger">*</span></label>
                            <div class="input-wrapper">
                                <i class='bx bx-lock-alt input-icon-inner'></i>
                                <input type="password" name="password" id="password" class="form-control pl-icon"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_repeat" class="form-label">Confirmar Contraseña <span
                                    class="text-danger">*</span></label>
                            <div class="input-wrapper">
                                <i class='bx bx-lock-alt input-icon-inner'></i>
                                <input type="password" name="password_repeat" id="password_repeat"
                                    class="form-control pl-icon" placeholder="••••••••" required>
                                <small id="pass-feedback"
                                    style="display:none; font-size: 11px; margin-top: 5px; font-weight: 600;"></small>
                            </div>
                        </div>
                    </div>

                    <div class="form-row mt-3">
                        <div class="form-group full-width">
                            <label for="descripcion" class="form-label">Descripción / Notas</label>
                            <div class="input-wrapper">
                                <textarea name="descripcion" id="descripcion" class="form-control" rows="3"
                                    placeholder="Información adicional sobre el usuario (Opcional)..."></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <div class="form-actions">
                        <button type="submit" class="btn-primary btn-lg">
                            <i class='bx bx-save'></i> Registrar Usuario
                        </button>
                        <a href="<?php echo APP_URL; ?>admin/usuarios/" class="btn-secondary btn-lg">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>


</main>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/admin/layout/footer.php"); ?>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/layout/mensaje.php"); ?>
<style>
    /* --- Contenedor Base --- */
    .custom-form-container {
        border: 1px solid rgba(0, 0, 0, 0.05);
        /* Borde sutil */
        overflow: visible;
        /* Permite sombras */
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .header-title-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .icon-title {
        font-size: 24px;
        color: var(--primary-color);
        background: rgba(109, 93, 252, 0.1);
        padding: 8px;
        border-radius: 8px;
    }

    /* --- Grids Responsivos --- */
    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .mt-3 {
        margin-top: 25px;
    }

    /* --- Estilos de Etiquetas (Labels) --- */
    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 13px;
        color: var(--text-main);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .text-danger {
        color: var(--color-danger);
    }

    /* --- Inputs Estilizados (CORREGIDO) --- */
    .form-control {
        width: 100%;
        padding: 12px 15px;
        font-size: 14px;
        font-family: var(--font-family-main);
        color: var(--text-main);
        background-color: var(--bg-input);

        /* CAMBIO: Borde morado sutil por defecto (15% de opacidad) */
        border: 1.5px solid var(--primary-color) !important;

        border-radius: var(--radius-md);
        outline: none;

        /* Transición suave para que el cambio al focus sea fluido */
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Estado Focus (Activo) */
    .form-control:focus {
        background-color: var(--bg-card) !important;

        /* CAMBIO: Borde más intenso y sólido al estar activo */
        border-color: var(--primary-color);

        /* CAMBIO: Elevación sutil y resplandor mejorado */
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.12);
    }

    /* Padding extra a la izquierda si tiene icono (Mantenlo igual) */
    .form-control.pl-icon {
        padding-left: 45px;
    }

    /* --- Input con Icono Interno (Left Icon) --- */
    .input-wrapper {
        position: relative;
    }

    .input-icon-inner {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 18px;
        pointer-events: none;
        /* Permite hacer clic a través del icono */
        transition: color 0.3s;
    }

    /* Padding extra a la izquierda si tiene icono */
    .form-control.pl-icon {
        padding-left: 45px;
    }

    /* Al hacer focus, el icono también se colorea */
    .form-control:focus+.input-icon-inner,
    .input-wrapper:focus-within .input-icon-inner {
        color: var(--primary-color);
    }

    /* --- Input Group (Select + Botón) --- */
    .input-group-append {
        display: flex;
        align-items: stretch;
        /* Misma altura */
        position: relative;
    }

    /* Icono decorativo para el select */
    .input-group-append .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        z-index: 1;
        pointer-events: none;
    }

    .input-group-append select {
        padding-left: 45px;
        /* Espacio para el icono */
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .btn-append {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0 20px;
        border-top-right-radius: var(--radius-md);
        border-bottom-right-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background 0.2s;
        text-decoration: none;
    }

    .btn-append:hover {
        background: var(--primary-dark);
    }

    /* --- Textarea --- */
    textarea.form-control {
        resize: vertical;
        /* Solo redimensionar verticalmente */
        min-height: 80px;
    }

    /* --- Separadores y Botones --- */
    .form-divider {
        border: 0;
        border-top: 1px dashed var(--text-muted);
        opacity: 0.2;
        margin: 30px 0;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        /* Botones a la derecha */
    }

    .btn-lg {
        padding: 12px 30px;
        font-size: 15px;
        letter-spacing: 0.5px;
    }

    /* Lógica JS colapso (Solo necesaria si no está en tu style global) */
    .card.collapsed .card-body {
        display: none;
    }

    /* --- Estilos Dinámicos de Validación --- */

    /* Cuando es correcto: El icono brilla en verde */
    .input-wrapper.pass-success .input-icon-inner {
        color: var(--color-success) !important;
        filter: drop-shadow(0 0 5px rgba(0, 224, 150, 0.4));
    }

    /* Cuando es incorrecto: El campo vibra sutilmente */
    .input-wrapper.pass-error .input-icon-inner {
        color: var(--color-danger) !important;
    }

    .input-wrapper.pass-error .form-control {
        animation: shakeError 0.4s cubic-bezier(.36, .07, .19, .97) both;
    }

    /* Animación de vibración (Shake) */
    @keyframes shakeError {

        10%,
        90% {
            transform: translate3d(-1px, -2px, 0);
        }

        20%,
        80% {
            transform: translate3d(2px, -2px, 0);
        }

        30%,
        50%,
        70% {
            transform: translate3d(-4px, -2px, 0);
        }

        40%,
        60% {
            transform: translate3d(4px, -2px, 0);
        }
    }
</style>