<aside class="sidebar" id="sidebar">
    <div class="logo-content">
        <div class="logo">
            <i class="bx bxl-codepen"></i>
            <span class="logo_name">ADRICELL</span>
        </div>
        <i class="bx bx-menu" id="btn-menu"></i>
    </div>

    <ul class="nav-list">
        <li>
            <a href="<?php echo APP_URL; ?>admin/" class="active">
                <i class="bx bxs-grid-alt"></i>
                <span class="links_name">Dashboard</span>
            </a>
            <span class="tooltip">Dashboard</span>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="#">
                    <i class="bx bxs-package"></i>
                    <span class="links_name">Inventario</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="#"><i class="bx bx-barcode"></i> Productos</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-category"></i> Categorías</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-store-alt"></i> Depósitos</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-transfer"></i> Transferencias</a>
                </li>
            </ul>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="#">
                    <i class="bx bxs-truck"></i>
                    <span class="links_name">Abastecimiento</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="#"><i class="bx bx-list-plus"></i> Nueva Compra</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-group"></i> Proveedores</a>
                </li>
            </ul>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="#">
                    <i class="bx bxs-badge-dollar"></i>
                    <span class="links_name">Ventas</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="#"><i class="bx bx-cart"></i> Punto de Venta</a>
                </li>
                <li>
                    <a href="#"><i class="bx bxs-user-detail"></i> Clientes</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-shield-quarter"></i> Garantías</a>
                </li>
            </ul>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="#">
                    <i class="bx bxs-wallet"></i>
                    <span class="links_name">Finanzas</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="#"><i class="bx bx-money-withdraw"></i> Caja
                        (Apertura/Cierre)</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-trending-down"></i> Gastos</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-credit-card"></i> Créditos y Abonos</a>
                </li>
            </ul>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="<?php echo APP_URL; ?>admin/usuarios/">
                    <i class="bx bxs-user-account"></i>
                    <span class="links_name">Usuarios</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="<?php echo APP_URL; ?>admin/usuarios/"><i class="bx bx-user-circle"></i> Gestionar
                        Usuarios</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-key"></i> Roles y Permisos</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="#">
                <i class="bx bxs-megaphone"></i>
                <span class="links_name">Anuncios</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bx bxs-spreadsheet"></i>
                <span class="links_name">Reportes</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bx bxs-file-find"></i>
                <span class="links_name">Auditoría</span>
            </a>
        </li>

        <li class="has-submenu">
            <div class="iocn-link">
                <a href="#">
                    <i class="bx bxs-cog"></i>
                    <span class="links_name">Configuración</span>
                </a>
                <i class="bx bxs-chevron-down arrow"></i>
            </div>
            <ul class="sub-menu">
                <li>
                    <a href="#"><i class="bx bx-dollar-circle"></i> Divisas y Tasas</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-buildings"></i> Datos de Empresa</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-calculator"></i> Impuestos / IVA</a>
                </li>
                <li>
                    <a href="#"><i class="bx bx-server"></i> Sistema y Backup</a>
                </li>
            </ul>
        </li>
    </ul>

    <div class="profile-content">
        <div class="profile">
            <div class="profile-details">
                <img src="https://i.pravatar.cc/150?img=11" alt="Alvaro" />
                <div class="name_job">
                    <div class="name"><?php echo $_SESSION['sesion_nombres']; ?></div>
                    <div class="job">Web Dev</div>
                </div>
            </div>
            <a href="<?php echo APP_URL ?>login/logout.php"><i class="bx bx-log-out" id="log_out"></i></a>
        </div>
    </div>
</aside>