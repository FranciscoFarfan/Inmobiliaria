-- ============================================
-- Base de datos para Inmobiliaria Nube
-- ============================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS inmuebles CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE inmuebles;

-- ============================================
-- Tabla: casas
-- Almacena información de propiedades inmobiliarias
-- ============================================
CREATE TABLE IF NOT EXISTS casas (
    -- Identificador único de la propiedad
    id_casa INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Nombre o título de la propiedad
    nombre VARCHAR(255) NOT NULL,
    
    -- Tipo de propiedad: 'casa', 'depa' (departamento), 'otro'
    tipoC ENUM('casa', 'depa', 'otro') NOT NULL DEFAULT 'casa',
    
    -- Tipo de transacción: 'venta' o 'renta'
    tipo ENUM('venta', 'renta') NOT NULL DEFAULT 'venta',
    
    -- Precio de la propiedad (venta o renta mensual)
    precio DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    
    -- Dirección completa de la propiedad
    direccion TEXT,
    
    -- Código iframe de Google Maps para mostrar ubicación
    maps TEXT,
    
    -- Número de recámaras/cuartos
    nCuartos INT DEFAULT 0,
    
    -- Número de baños
    nBanos INT DEFAULT 0,
    
    -- Área en metros cuadrados
    area DECIMAL(10, 2) DEFAULT 0.00,
    
    -- Número de pisos
    nPisos INT DEFAULT 0,
    
    -- Número de lugares de estacionamiento/cochera
    nCochera INT DEFAULT 0,
    
    -- Detalles adicionales de la propiedad
    detalles TEXT,
    
    -- Estado de la propiedad: TRUE = activa (visible), FALSE = inactiva (oculta)
    activo BOOLEAN DEFAULT TRUE,
    
    -- Fecha de creación del registro
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Fecha de última actualización
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Índices para mejorar el rendimiento
    INDEX idx_tipo (tipo),
    INDEX idx_tipoC (tipoC),
    INDEX idx_activo (activo),
    INDEX idx_precio (precio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Datos de ejemplo
-- ============================================

INSERT INTO casas (nombre, tipoC, tipo, precio, direccion, maps, nCuartos, nBanos, area, nPisos, nCochera, detalles, activo) VALUES
(
    'Casa en Lomas del Pedregal',
    'casa',
    'venta',
    2500000.00,
    'Lomas del Pedregal #123, San Luis Potosí, SLP',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d923.958842455162!2d-100.98322362426917!3d22.13225179548401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a98a08d05bfa3%3A0x2b8bcbe9671b9aa5!2sC.%20Independencia%202920A%2C%20Himno%20Nacional%201ra%20Secc%2C%2078280%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1705105052184!5m2!1ses-419!2smx" width="100%" height="400px" frameborder="0" style="border:0;" allowfullscreen=""></iframe>',
    3,
    2,
    180.00,
    2,
    2,
    'Casa amplia con jardín, sala, comedor, cocina integral, cuarto de servicio',
    TRUE
),
(
    'Departamento en Centro Histórico',
    'depa',
    'renta',
    8500.00,
    'Av. Carranza #456, Centro, San Luis Potosí, SLP',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d923.958842455162!2d-100.98322362426917!3d22.13225179548401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a98a08d05bfa3%3A0x2b8bcbe9671b9aa5!2sC.%20Independencia%202920A%2C%20Himno%20Nacional%201ra%20Secc%2C%2078280%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1705105052184!5m2!1ses-419!2smx" width="100%" height="400px" frameborder="0" style="border:0;" allowfullscreen=""></iframe>',
    2,
    1,
    85.00,
    1,
    1,
    'Departamento amueblado, 2do piso, cerca de plaza principal',
    TRUE
),
(
    'Casa en Tangamanga',
    'casa',
    'venta',
    3200000.00,
    'Fracc. Tangamanga #789, San Luis Potosí, SLP',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d923.958842455162!2d-100.98322362426917!3d22.13225179548401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a98a08d05bfa3%3A0x2b8bcbe9671b9aa5!2sC.%20Independencia%202920A%2C%20Himno%20Nacional%201ra%20Secc%2C%2078280%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1705105052184!5m2!1ses-419!2smx" width="100%" height="400px" frameborder="0" style="border:0;" allowfullscreen=""></iframe>',
    4,
    3,
    250.00,
    2,
    3,
    'Casa residencial con alberca, terraza, jardín amplio, cocina integral de lujo',
    TRUE
),
(
    'Local Comercial en Zona Industrial',
    'otro',
    'renta',
    15000.00,
    'Zona Industrial #321, San Luis Potosí, SLP',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d923.958842455162!2d-100.98322362426917!3d22.13225179548401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a98a08d05bfa3%3A0x2b8bcbe9671b9aa5!2sC.%20Independencia%202920A%2C%20Himno%20Nacional%201ra%20Secc%2C%2078280%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1705105052184!5m2!1ses-419!2smx" width="100%" height="400px" frameborder="0" style="border:0;" allowfullscreen=""></iframe>',
    0,
    2,
    300.00,
    1,
    5,
    'Local comercial con bodega, oficinas, baño completo, área de carga y descarga',
    TRUE
),
(
    'Departamento Amueblado Polanco',
    'depa',
    'renta',
    12000.00,
    'Polanco #555, San Luis Potosí, SLP',
    '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d923.958842455162!2d-100.98322362426917!3d22.13225179548401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a98a08d05bfa3%3A0x2b8bcbe9671b9aa5!2sC.%20Independencia%202920A%2C%20Himno%20Nacional%201ra%20Secc%2C%2078280%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1705105052184!5m2!1ses-419!2smx" width="100%" height="400px" frameborder="0" style="border:0;" allowfullscreen=""></iframe>',
    3,
    2,
    120.00,
    1,
    2,
    'Departamento de lujo completamente amueblado, 3er piso, balcón, área de lavandería',
    TRUE
);

-- ============================================
-- Consultas útiles
-- ============================================

-- Ver todas las propiedades activas
-- SELECT * FROM casas WHERE activo = TRUE;

-- Ver solo casas en venta
-- SELECT * FROM casas WHERE tipo = 'venta' AND activo = TRUE;

-- Ver solo propiedades en renta
-- SELECT * FROM casas WHERE tipo = 'renta' AND activo = TRUE;

-- Ver propiedades por tipo (casa, depa, otro)
-- SELECT * FROM casas WHERE tipoC = 'casa' AND activo = TRUE;

-- Buscar propiedades por rango de precio
-- SELECT * FROM casas WHERE precio BETWEEN 1000000 AND 3000000 AND activo = TRUE;
