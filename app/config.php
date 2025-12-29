<?php
// ? VARIABLES DEL SERVIDOR ? //
define('SERVIDOR', 'localhost'); // * HOST DEL SERVIDOR
define('USUARIO', 'root'); // * USUARIO DE LA BASE DE DATOS
define('PASSWORD', '31574578.s'); // * CLAVE BASE DE DATOS
define('BD', 'adricell'); // * NOMBRE DE LA BASE DE DATOS

// ? VARIABLES DE LA APP ? //
define('APP_NAME', 'ADRICELL - ADMIN'); // * NOMBRE DE LA APP
define('APP_URL', 'http://localhost/adricell_Store/'); // * URL DE LA APP
define('KEY_API_MAPS', ''); // * DATOS DE APIS PARA MAPAS
define('ROOT_PATH', __DIR__);

// ! VARIABLE DE CONEXION A LA BASE DE DATOS //
$servidor = "mysql:dbname=" . BD . ";host=" . SERVIDOR; // * AQUI DONDE ESTA LA VARIABLE A LA BASE DE DATOS O CONEXION A LA MISMA

// ? BLOQUE DE CODIGO PARA LA CONEXION A LA BASE DE DATOS CON UN TRY CATCH

try {
    $pdo = new PDO(
        $servidor,
        USUARIO,
        PASSWORD,
        array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexion: " . $e->getMessage();
    exit;
}

date_default_timezone_set('America/Caracas'); // * DEFENIR LA ZONA HORARIA DE LA APLICACION
$fecha_Hora = date('Y-m-d H:i:s');
$fecha_Actual = date('Y-m-d');
$dia_actual = date('d');
$mes_actual = date('m');
$actual_year = date('Y');
// Útiles para reportes financieros (Cierres de mes en Caja)
$primer_dia_mes = date('Y-m-01');
$ultimo_dia_mes = date('Y-m-t');


// =============================================================================
// * 2. ESTADOS GLOBALES 
// =============================================================================
$estado_de_registro = '1'; // Activo
$estado_inactivo    = '0'; // Inactivo/Eliminado lógico


// =============================================================================
// * 3. VARIABLES DE NEGOCIO Y FINANZAS (Para Ventas y Gastos) 
// =============================================================================
$IVA_porcentaje = 16;         // Valor del IVA para cálculos en facturación
$moneda_simbolo = "$";        // Símbolo para mostrar en vistas (podría ser Bs)
$moneda_nombre  = "USD";      // Nombre de la moneda base del sistema


// =============================================================================
// * 4.  CONFIGURACIÓN DE ALERTAS Y PRIORIDADES (Para tabla 'anuncios')
// =============================================================================
// Colores basados en clases de Bootstrap para la columna 'color_alerta'
$color_info     = "info";
$color_success  = "success";
$color_warning  = "warning";
$color_danger   = "danger";

// Prioridades de anuncios
$prioridad_alta  = "ALTA";
$prioridad_media = "MEDIA";
$prioridad_baja  = "BAJA";


// =============================================================================
// * 5. CONFIGURACIÓN DE INVENTARIO (Para tu tabla 'productos')
// =============================================================================
$stock_critico_global = 5; // Referencia para alertas cuando no se defina stock_minimo


// =============================================================================
// * 6. ESTADOS DE PROCESOS (Para Enums en tu SQL)
// =============================================================================
// Estados de Venta
$venta_pagada    = "PAGADA";
$venta_pendiente = "PENDIENTE";
$venta_anulada   = "ANULADA";

// Estados de Crédito
$credito_pendiente = "PENDIENTE";
$credito_cancelado = "CANCELADO";

// Estados de Garantía
$garantia_activa    = "ACTIVA";
$garantia_reclamada = "RECLAMADA";
$garantia_vencida   = "VENCIDA";

// Año en el que iniciaste el proyecto
$anio_inicio = "2022";

// Lógica: Si el año de inicio es igual al actual, solo muestra el actual. 
// Si el actual es mayor, muestra el rango (Ej: 2022 - 2026).
$periodo_app = ($anio_inicio == $actual_year) ? $anio_inicio : "$anio_inicio - $actual_year";
