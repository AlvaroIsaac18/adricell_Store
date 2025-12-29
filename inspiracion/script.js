document.addEventListener("DOMContentLoaded", () => {

    // ==========================================
    // 1. SELECCIÓN DE ELEMENTOS DEL DOM
    // ==========================================
    const sidebar = document.querySelector(".sidebar");
    const closeBtn = document.querySelector("#btn-menu"); // Botón interno (Desktop)
    const headerToggle = document.querySelector("#header-toggle"); // Botón Hamburguesa (Móvil)
    const overlay = document.querySelector("#overlay"); // Fondo oscuro
    const themeBtn = document.querySelector("#theme-toggle");
    const notifIcon = document.querySelector("#bell-icon");
    const notifDropdown = document.querySelector("#notification-dropdown");
    const arrows = document.querySelectorAll(".arrow"); // Flechas de submenú

    // ==========================================
    // 2. LÓGICA DEL MENÚ (DESKTOP VS MÓVIL)
    // ==========================================

    // --- A. LÓGICA MÓVIL (Nuevo botón y Overlay) ---
    if (headerToggle) {
        headerToggle.addEventListener("click", () => {
            // En móvil usamos la clase 'mobile-active' definida en tu CSS
            sidebar.classList.add("mobile-active");
            overlay.classList.add("visible");
        });
    }

    // Cerrar al tocar el fondo oscuro (Overlay)
    if (overlay) {
        overlay.addEventListener("click", () => {
            sidebar.classList.remove("mobile-active");
            overlay.classList.remove("visible");
        });
    }

    // --- B. LÓGICA DESKTOP (Colapsar Sidebar) ---
    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            sidebar.classList.toggle("open");
            menuBtnChange();
        });
    }

    // Función auxiliar para cambiar el icono del botón interno
    function menuBtnChange() {
        if (sidebar.classList.contains("open")) {
            closeBtn.classList.replace("bx-menu", "bx-menu-alt-right");
        } else {
            closeBtn.classList.replace("bx-menu-alt-right", "bx-menu");
            // Opcional: Cerrar submenús al colapsar en desktop para limpieza
            closeAllSubmenus();
        }
    }

    // ==========================================
    // 3. GESTIÓN DE SUBMENÚS (ACORDEÓN)
    // ==========================================
    arrows.forEach(arrow => {
        arrow.addEventListener("click", (e) => {
            // Detenemos propagación para que no afecte otros clics
            e.stopPropagation();

            // Si el sidebar está cerrado en desktop, lo abrimos primero
            if (!sidebar.classList.contains("open") && window.innerWidth > 768) {
                sidebar.classList.add("open");
                menuBtnChange();
            }

            // Seleccionamos el LI padre
            const parentLi = arrow.closest(".has-submenu");

            // (Opcional) Si quieres que solo se abra uno a la vez, descomenta esto:
            // closeAllSubmenus(); 

            parentLi.classList.toggle("showSubmenu");
        });
    });

    function closeAllSubmenus() {
        document.querySelectorAll(".has-submenu").forEach(el => {
            el.classList.remove("showSubmenu");
        });
    }

    // ==========================================
    // 4. SISTEMA DE NOTIFICACIONES
    // ==========================================
    if (notifIcon && notifDropdown) {
        notifIcon.addEventListener("click", (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle("show");
        });

        // Cerrar al hacer clic fuera
        document.addEventListener("click", (e) => {
            if (!notifDropdown.contains(e.target) && !notifIcon.contains(e.target)) {
                notifDropdown.classList.remove("show");
            }
        });
    }

    // ==========================================
    // 5. MODO OSCURO (Persistencia)
    // ==========================================
    // Cargar preferencia guardada
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");

            // Guardar en LocalStorage
            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
            } else {
                localStorage.setItem("theme", "light");
            }

            // Actualizar gráficos si es necesario (para cambiar colores de líneas)
            updateChartsTheme();
        });
    }

    // ==========================================
    // 6. INICIALIZACIÓN DE GRÁFICOS (Chart.js)
    // ==========================================
    // Definimos las variables de los gráficos fuera para poder actualizarlos
    let mainChartInstance = null;
    let donutChartInstance = null;

    function initCharts() {
        // --- Gráfico Principal (Líneas) ---
        const ctxMain = document.getElementById('mainChart');
        if (ctxMain) {
            mainChartInstance = new Chart(ctxMain.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Online',
                        data: [12, 19, 3, 5, 2, 3],
                        borderColor: '#6d5dfc',
                        backgroundColor: 'rgba(109, 93, 252, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Tienda',
                        data: [8, 11, 13, 9, 12, 14],
                        borderColor: '#ffbb00',
                        backgroundColor: 'rgba(255, 187, 0, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // --- Gráfico Circular (Donut) ---
        const ctxDonut = document.getElementById('donutChart');
        if (ctxDonut) {
            donutChartInstance = new Chart(ctxDonut.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Venta', 'Distribución', 'Devolución'],
                    datasets: [{
                        data: [300, 50, 100],
                        backgroundColor: ['#6d5dfc', '#ffbb00', '#ff4d4d'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '75%'
                }
            });
        }
    }

    // Función auxiliar para redibujar gráficos si cambia el tema (Opcional)
    function updateChartsTheme() {
        if (mainChartInstance) mainChartInstance.update();
        if (donutChartInstance) donutChartInstance.update();
    }

    // Iniciar gráficos
    initCharts();
});

// ==========================================
// 7. LÓGICA DE CARDS EXPANDIBLES (WIDGETS)
// ==========================================

// Selector para todos los botones de colapso
const collapseButtons = document.querySelectorAll('[data-widget="collapse"]');
const removeButtons = document.querySelectorAll('[data-widget="remove"]');

// Funcionalidad Colapsar
collapseButtons.forEach(btn => {
    btn.addEventListener("click", (e) => {
        e.preventDefault();
        // Buscar la tarjeta padre más cercana
        const card = btn.closest('.card');
        const icon = btn.querySelector('i');

        // Alternar clase
        card.classList.toggle('collapsed');

        // Cambiar icono (UX Visual)
        if (card.classList.contains('collapsed')) {
            icon.classList.replace('bx-minus', 'bx-plus');

            // Si no usamos el wrapper de grid (fallback para navegadores viejos)
            // card.querySelector('.card-body').style.display = 'none'; 
        } else {
            icon.classList.replace('bx-plus', 'bx-minus');
            // card.querySelector('.card-body').style.display = 'block';
        }
    });
});

// Funcionalidad Remover (Cerrar tarjeta)
removeButtons.forEach(btn => {
    btn.addEventListener("click", (e) => {
        e.preventDefault();
        const card = btn.closest('.card');

        // Animación de salida
        card.style.transition = "all 0.3s ease";
        card.style.opacity = "0";
        card.style.transform = "scale(0.9)";

        setTimeout(() => {
            card.remove();
        }, 300);
    });
});

document.addEventListener("DOMContentLoaded", function () {

    // Función auxiliar para obtener colores de tus variables CSS
    const getStyleColor = (variable) => getComputedStyle(document.body).getPropertyValue(variable).trim();

    // --- 1. GRÁFICA DE LÍNEAS (CON PUNTOS RESALTADOS Y GRIDS SUAVES) ---
    const ctxLine = document.getElementById('lineChart').getContext('2d');

    const gradPurple = ctxLine.createLinearGradient(0, 0, 0, 300);
    gradPurple.addColorStop(0, 'rgba(109, 93, 252, 0.4)');
    gradPurple.addColorStop(1, 'rgba(109, 93, 252, 0.0)');

    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Feb', 'Mar', 'Apr', 'May'],
            datasets: [{
                data: [15, 35, 25, 45, 35, 60],
                borderColor: '#6d5dfc',
                backgroundColor: gradPurple,
                fill: true,
                tension: 0.5, // Curva suave idéntica a la imagen
                pointRadius: 0, // Ocultamos puntos normales
                pointHoverRadius: 6,
                borderWidth: 3
            }, {
                data: [10, 25, 20, 30, 25, 40],
                borderColor: '#ffbb00',
                backgroundColor: 'transparent',
                fill: false,
                tension: 0.5,
                pointRadius: 0,
                borderWidth: 3,
                borderDash: [5, 5] // Línea punteada para el segundo dataset
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawTicks: false
                    },
                    border: {
                        display: false
                    },
                    ticks: {
                        display: false
                    }
                }
            }
        }
    });

    // --- 2. GRÁFICA DE DONA (CON TEXTO CENTRAL Y PUNTAS REDONDEADAS) ---
    const ctxDonut = document.getElementById('donutChart').getContext('2d');

    // Plugin para el texto central "80% Transactions"
    const centerTextPlugin = {
        id: 'centerText',
        afterDatasetsDraw(chart) {
            const {
                ctx,
                chartArea: {
                    top,
                    bottom,
                    left,
                    right,
                    width,
                    height
                }
            } = chart;
            ctx.save();

            // Texto principal (80%)
            ctx.font = 'bold 30px Poppins';
            ctx.fillStyle = getStyleColor('--text-main');
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('80%', width / 2, height / 2 + top - 10);

            // Subtexto (Transactions)
            ctx.font = '14px Poppins';
            ctx.fillStyle = getStyleColor('--text-muted');
            ctx.fillText('Transactions', width / 2, height / 2 + top + 20);
            ctx.restore();
        }
    };

    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'Other'],
            datasets: [{
                data: [80, 40, 25],
                backgroundColor: ['#6d5dfc', '#ff4d4d', '#ffbb00'],
                borderWidth: 0,
                borderRadius: 20, // Puntas redondeadas (Solo Chart.js 3.0+)
                spacing: 10, // Espacio entre segmentos
                cutout: '85%' // Dona más fina
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        },
        plugins: [centerTextPlugin] // Activamos el plugin de texto
    });
});