-- =============================================================================
-- BASE DE DATOS: ADRICELL V2 (COMPLETA Y ACTUALIZADA)
-- =============================================================================

-- 1. SEGURIDAD Y ACCESO
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE,
    fyh_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fyh_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado TINYINT(1) DEFAULT 1,
    FOREIGN KEY (rol_id) REFERENCES roles (id_rol)
) ENGINE=InnoDB;

-- 2. INVENTARIO Y PRODUCTOS
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL,
    estado TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    codigo_barra VARCHAR(100) UNIQUE,
    nombre_producto VARCHAR(255) NOT NULL,
    stock_actual INT DEFAULT 0,
    stock_minimo INT DEFAULT 5,
    precio_compra DECIMAL(18,2) NOT NULL,
    precio_venta DECIMAL(18,2) NOT NULL,
    estado TINYINT(1) DEFAULT 1,
    FOREIGN KEY (categoria_id) REFERENCES categorias (id_categoria)
) ENGINE=InnoDB;

CREATE TABLE historial_precios (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    precio_anterior DECIMAL(18,2),
    precio_nuevo DECIMAL(18,2),
    fecha_cambio DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos (id_producto) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. DEPÓSITOS Y TRANSFERENCIAS (NUEVO)
CREATE TABLE depositos (
    id_deposito INT AUTO_INCREMENT PRIMARY KEY,
    nombre_deposito VARCHAR(100) NOT NULL, -- Ej: Tienda Principal, Almacén B
    ubicacion VARCHAR(255),
    estado TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE transferencias (
    id_transferencia INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    deposito_origen_id INT NOT NULL,
    deposito_destino_id INT NOT NULL,
    cantidad INT NOT NULL,
    usuario_id INT NOT NULL,
    observaciones TEXT,
    fecha_transferencia DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos (id_producto),
    FOREIGN KEY (deposito_origen_id) REFERENCES depositos (id_deposito),
    FOREIGN KEY (deposito_destino_id) REFERENCES depositos (id_deposito),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB;

-- 4. ABASTECIMIENTO (COMPRAS)
CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,
    nombre_proveedor VARCHAR(255) NOT NULL,
    rif_nit VARCHAR(50) UNIQUE,
    telefono VARCHAR(50),
    estado TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE compras (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    proveedor_id INT NOT NULL,
    usuario_id INT NOT NULL,
    nro_comprobante VARCHAR(100),
    total_compra DECIMAL(18,2) NOT NULL,
    fecha_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores (id_proveedor),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB;

CREATE TABLE detalle_compras (
    id_detalle_compra INT AUTO_INCREMENT PRIMARY KEY,
    compra_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario_compra DECIMAL(18,2) NOT NULL,
    FOREIGN KEY (compra_id) REFERENCES compras (id_compra) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos (id_producto)
) ENGINE=InnoDB;

-- 5. VENTAS Y CLIENTES
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(255) NOT NULL,
    cedula_rif VARCHAR(50) UNIQUE,
    puntos_fidelidad INT DEFAULT 0,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    usuario_id INT NOT NULL,
    nro_factura VARCHAR(100) UNIQUE,
    total_venta DECIMAL(18,2) NOT NULL,
    fecha_venta DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado_venta ENUM('PAGADA', 'PENDIENTE', 'ANULADA') DEFAULT 'PAGADA',
    FOREIGN KEY (cliente_id) REFERENCES clientes (id_cliente),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB;

CREATE TABLE detalle_ventas (
    id_detalle_venta INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(18,2) NOT NULL,
    subtotal DECIMAL(18,2) NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES ventas (id_venta) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos (id_producto)
) ENGINE=InnoDB;

-- 6. FINANZAS Y CAJA (INCLUYE GASTOS FIJOS/VARIABLES)
CREATE TABLE metodos_pago (
    id_metodo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_metodo VARCHAR(50) NOT NULL -- Efectivo, Tarjeta, Crédito, etc.
) ENGINE=InnoDB;

CREATE TABLE ventas_pagos (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    metodo_id INT NOT NULL,
    monto_pagado DECIMAL(18,2) NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES ventas (id_venta),
    FOREIGN KEY (metodo_id) REFERENCES metodos_pago (id_metodo)
) ENGINE=InnoDB;

CREATE TABLE cajas (
    id_caja INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    monto_apertura DECIMAL(18,2) NOT NULL,
    monto_cierre DECIMAL(18,2),
    monto_real_cierre DECIMAL(18,2),
    fecha_apertura DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_cierre DATETIME,
    estado TINYINT(1) DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB;

CREATE TABLE categorias_gastos (
    id_categoria_gasto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL, -- Alquiler, Sueldos, Publicidad
    tipo_gasto ENUM('FIJO', 'VARIABLE') DEFAULT 'VARIABLE',
    estado TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE gastos (
    id_gasto INT AUTO_INCREMENT PRIMARY KEY,
    caja_id INT NOT NULL,
    categoria_gasto_id INT NOT NULL, -- Relación con la nueva tabla de categorías
    descripcion VARCHAR(255) NOT NULL,
    monto DECIMAL(18,2) NOT NULL,
    fecha_gasto DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (caja_id) REFERENCES cajas (id_caja),
    FOREIGN KEY (categoria_gasto_id) REFERENCES categorias_gastos (id_categoria_gasto)
) ENGINE=InnoDB;

CREATE TABLE creditos_clientes (
    id_credito INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    monto_total DECIMAL(18,2) NOT NULL,
    monto_restante DECIMAL(18,2) NOT NULL,
    estado_credito ENUM('PENDIENTE', 'CANCELADO') DEFAULT 'PENDIENTE',
    FOREIGN KEY (venta_id) REFERENCES ventas (id_venta)
) ENGINE=InnoDB;

CREATE TABLE abonos_clientes (
    id_abono INT AUTO_INCREMENT PRIMARY KEY,
    credito_id INT NOT NULL,
    monto_abono DECIMAL(18,2) NOT NULL,
    fecha_abono DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (credito_id) REFERENCES creditos_clientes (id_credito)
) ENGINE=InnoDB;

-- 7. GARANTÍAS, ANUNCIOS Y AUDITORÍA
CREATE TABLE garantias (
    id_garantia INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    imei_serie VARCHAR(100),
    fecha_vencimiento DATE NOT NULL,
    estado_garantia ENUM('ACTIVA', 'RECLAMADA', 'VENCIDA') DEFAULT 'ACTIVA',
    FOREIGN KEY (venta_id) REFERENCES ventas (id_venta),
    FOREIGN KEY (producto_id) REFERENCES productos (id_producto)
) ENGINE=InnoDB;

CREATE TABLE anuncios (
    id_anuncio INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    color_alerta VARCHAR(50) DEFAULT 'info', -- bootstrap colors: success, danger, warning, info
    prioridad ENUM('BAJA', 'MEDIA', 'ALTA') DEFAULT 'MEDIA',
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    estado TINYINT(1) DEFAULT 1,
    fyh_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE auditoria (
    id_auditoria INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tabla_afectada VARCHAR(50),
    accion ENUM('INSERT', 'UPDATE', 'DELETE'),
    descripcion TEXT,
    ip_address VARCHAR(45),
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id_usuario)
) ENGINE=InnoDB;