-- CONFIMED - Estructura de Base de Datos Contable
-- Servidor: MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS confimed_contable CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE confimed_contable;

-- 1. Tabla de Usuarios y Roles
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    rol VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insertar credenciales de la demo
INSERT INTO usuarios (usuario, clave, nombre_completo, rol) VALUES
('admin', 'admin123', 'Administrador General', 'Administrador General'),
('laboratorio', 'lab123', 'Sector Laboratorio', 'Sector Laboratorio'),
('confimed', 'confi123', 'Sector Confimed', 'Sector Confimed');

-- 2. Tabla de Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(150) NOT NULL,
    cuit VARCHAR(20) NOT NULL UNIQUE,
    condicion_fiscal VARCHAR(50) NOT NULL,
    honorario_mensual DECIMAL(12,2) DEFAULT 0.00,
    saldo_actual DECIMAL(12,2) DEFAULT 0.00,
    telefono VARCHAR(50),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabla de Cuenta Corriente Clientes (Historial Ledger)
CREATE TABLE IF NOT EXISTS cta_cte_clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    fecha DATE NOT NULL,
    concepto VARCHAR(255) NOT NULL,
    debe DECIMAL(12,2) DEFAULT 0.00,
    haber DECIMAL(12,2) DEFAULT 0.00,
    saldo_acumulado DECIMAL(12,2) DEFAULT 0.00,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabla de Proveedores
CREATE TABLE IF NOT EXISTS proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(150) NOT NULL,
    cuit VARCHAR(20) NOT NULL UNIQUE,
    saldo_pendiente DECIMAL(12,2) DEFAULT 0.00,
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabla de Cuenta Corriente Proveedores (Historial Ledger)
CREATE TABLE IF NOT EXISTS cta_cte_proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proveedor_id INT NOT NULL,
    fecha DATE NOT NULL,
    concepto VARCHAR(255) NOT NULL,
    debe DECIMAL(12,2) DEFAULT 0.00,
    haber DECIMAL(12,2) DEFAULT 0.00,
    saldo_acumulado DECIMAL(12,2) DEFAULT 0.00,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabla de Caja Diaria
CREATE TABLE IF NOT EXISTS caja_diaria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    concepto VARCHAR(255) NOT NULL,
    tipo ENUM('Ingreso', 'Egreso') NOT NULL,
    medio_pago VARCHAR(50) NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    usuario_id INT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;
