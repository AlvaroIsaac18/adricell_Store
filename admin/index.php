<?php
include_once("../app/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/app/controllers/usuarios/listado_de_usuarios.php");
include_once("./layout/header.php"); // todo el header con sus respectivas metas etiquetas y links
include_once("./layout/sidebar.php"); // ! BARRA LATERAL

?>

<main class="main-content">
    <?php include_once("./layout/navbar.php");  // * el navbar o cabezera 
    ?>
    <div class="content-wrapper">
        <section class="stats-row animate__animated animate__fadeInDown">
            <div class="stat-card card-purple">
                <div class="stat-icon"><i class="bx bxs-heart"></i></div>
                <div class="stat-info">
                    <h3>178+</h3>
                    <p>Save Products</p>
                </div>
            </div>
            <div class="stat-card card-blue">
                <div class="stat-icon"><i class="bx bxs-cube"></i></div>
                <div class="stat-info">
                    <h3>20+</h3>
                    <p>Stock Products</p>
                </div>
            </div>
            <div class="stat-card card-red">
                <div class="stat-icon"><i class="bx bxs-shopping-bag"></i></div>
                <div class="stat-info">
                    <h3>190+</h3>
                    <p>Sales Products</p>
                </div>
            </div>
            <div class="stat-card card-orange">
                <div class="stat-icon">
                    <i class="bx bxs-briefcase-alt-2"></i>
                </div>
                <div class="stat-info">
                    <h3>12+</h3>
                    <p>Job Application</p>
                </div>
            </div>
        </section>

        <section class="bottom-row animate__animated animate__fadeInUp">
            <div class="card activities-card">
                <h3>Recent Activities</h3>
                <div class="activity-list">
                    <div class="activity-item">
                        <span class="act-time">40m</span>
                        <div class="act-icon bg-red"><i class="bx bx-task"></i></div>
                        <div class="act-info">
                            <h4>Task Updated</h4>
                            <p>Nikolai Updated a Task</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <span class="act-time">1d</span>
                        <div class="act-icon bg-purple">
                            <i class="bx bx-user-voice"></i>
                        </div>
                        <div class="act-info">
                            <h4>Deal Added</h4>
                            <p>Panshi Updated a Task</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <span class="act-time">2h</span>
                        <div class="act-icon bg-blue"><i class="bx bx-news"></i></div>
                        <div class="act-info">
                            <h4>Published Article</h4>
                            <p>Sanshi Updated a Article</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card orders-card">
                <div class="card-header flex-between">
                    <div>
                        <h3>Order Status</h3>
                        <p class="text-muted">Overview of latest month</p>
                    </div>
                    <div class="table-actions">
                        <button class="btn-sm bg-primary">
                            <i class="bx bx-plus"></i> Add
                        </button>
                        <div class="search-sm">
                            <i class="bx bx-search"></i>
                            <input type="text" placeholder="Search" />
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>INVOICE</th>
                                <th>CUSTOMERS</th>
                                <th>FROM</th>
                                <th>PRICE</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>12386</td>
                                <td>Charly dues</td>
                                <td>Russia</td>
                                <td>$2652</td>
                                <td>
                                    <span class="status-badge status-process">Process</span>
                                </td>
                            </tr>
                            <tr>
                                <td>12387</td>
                                <td>Lara Croft</td>
                                <td>USA</td>
                                <td>$4500</td>
                                <td>
                                    <span class="status-badge status-open">Open</span>
                                </td>
                            </tr>
                            <tr>
                                <td>12388</td>
                                <td>Mario Bros</td>
                                <td>Italy</td>
                                <td>$1200</td>
                                <td>
                                    <span class="status-badge status-process">Process</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <div class="card card-expandable">
            <div class="card-header">
                <h3 class="card-title">Usuarios Recientes</h3>
                <div class="card-tools">
                    <span class="badge bg-purple">Nuevo</span>
                    <button type="button" class="btn-tool" data-widget="collapse">
                        <i class="bx bx-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body-wrapper">
                <div class="card-body">
                    <div class="charts-row" style="
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    gap: 25px;
                  ">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Análisis de Rendimiento</h3>
                            </div>
                            <div class="chart-container" style="position: relative; height: 300px; width: 100%">
                                <canvas id="lineChart"></canvas>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Transacciones</h3>
                            </div>
                            <div class="chart-container" style="position: relative; height: 300px; width: 100%">
                                <canvas id="donutChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    include_once("./layout/footer.php"); // * FOOTER CON TODOS LOS SCRIPTS NECESARIOS
    ?>
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/adricell_Store/layout/mensaje.php"); ?>