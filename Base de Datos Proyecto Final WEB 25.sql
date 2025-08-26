-- Crear la base de datos
CREATE DATABASE ReporterRD;
GO

USE ReporterRD;
GO

-- Tabla de provincias
CREATE TABLE provincias (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE(),
    activo BIT DEFAULT 1
);

-- Tabla de municipios
CREATE TABLE municipios (
    id INT IDENTITY(1,1) PRIMARY KEY,
    provincia_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE(),
    activo BIT DEFAULT 1,
    FOREIGN KEY (provincia_id) REFERENCES provincias(id)
);

-- Tabla de barrios
CREATE TABLE barrios (
    id INT IDENTITY(1,1) PRIMARY KEY,
    municipio_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE(),
    activo BIT DEFAULT 1,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de tipos de incidencia
CREATE TABLE tipos_incidencia (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    icono VARCHAR(50),
    color VARCHAR(7),
    fecha_creacion DATETIME DEFAULT GETDATE(),
    activo BIT DEFAULT 1
);

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    rol VARCHAR(20) DEFAULT 'reportero',
    provider VARCHAR(20) DEFAULT 'local', -- 'local', 'google', 'office365'
    provider_id VARCHAR(100), -- ID del usuario en el proveedor OAuth
    email_verificado BIT DEFAULT 0,
    fecha_registro DATETIME DEFAULT GETDATE(),
    ultimo_login DATETIME,
    activo BIT DEFAULT 1
);

-- Tabla de incidencias
CREATE TABLE incidencias (
    id INT IDENTITY(1,1) PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    fecha DATETIME NOT NULL,
    descripcion TEXT,
    provincia_id INT,
    municipio_id INT,
    barrio_id INT,
    coordenadas VARCHAR(100), -- Formato: 'latitud,longitud'
    muertos INT DEFAULT 0,
    heridos INT DEFAULT 0,
    perdidas DECIMAL(15,2) DEFAULT 0,
    redes_sociales VARCHAR(255),
    foto VARCHAR(255),
    usuario_id INT,
    estado VARCHAR(20) DEFAULT 'pendiente', -- 'pendiente', 'validado', 'rechazado'
    fecha_creacion DATETIME DEFAULT GETDATE(),
    fecha_validacion DATETIME,
    validador_id INT,
    FOREIGN KEY (provincia_id) REFERENCES provincias(id),
    FOREIGN KEY (municipio_id) REFERENCES municipios(id),
    FOREIGN KEY (barrio_id) REFERENCES barrios(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (validador_id) REFERENCES usuarios(id)
);

-- Tabla intermedia para tipos de incidencia (relación muchos a muchos)
CREATE TABLE incidencia_tipos (
    id INT IDENTITY(1,1) PRIMARY KEY,
    incidencia_id INT NOT NULL,
    tipo_id INT NOT NULL,
    FOREIGN KEY (incidencia_id) REFERENCES incidencias(id) ON DELETE CASCADE,
    FOREIGN KEY (tipo_id) REFERENCES tipos_incidencia(id)
);

-- Tabla de comentarios
CREATE TABLE comentarios (
    id INT IDENTITY(1,1) PRIMARY KEY,
    incidencia_id INT NOT NULL,
    usuario_id INT NOT NULL,
    comentario TEXT NOT NULL,
    fecha DATETIME DEFAULT GETDATE(),
    activo BIT DEFAULT 1,
    FOREIGN KEY (incidencia_id) REFERENCES incidencias(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de correcciones
CREATE TABLE correcciones (
    id INT IDENTITY(1,1) PRIMARY KEY,
    incidencia_id INT NOT NULL,
    usuario_id INT NOT NULL,
    campo VARCHAR(50) NOT NULL,
    valor_anterior VARCHAR(255),
    valor_nuevo VARCHAR(255),
    estado VARCHAR(20) DEFAULT 'pendiente', -- 'pendiente', 'aprobado', 'rechazado'
    fecha DATETIME DEFAULT GETDATE(),
    validador_id INT,
    fecha_validacion DATETIME,
    FOREIGN KEY (incidencia_id) REFERENCES incidencias(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (validador_id) REFERENCES usuarios(id)
);

-- Tabla de notificaciones
CREATE TABLE notificaciones (
    id INT IDENTITY(1,1) PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    mensaje TEXT NOT NULL,
    tipo VARCHAR(50) NOT NULL, -- 'validacion', 'correccion', 'comentario', 'sistema'
    leida BIT DEFAULT 0,
    fecha_creacion DATETIME DEFAULT GETDATE(),
    fecha_leida DATETIME,
    enlace VARCHAR(255),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de configuración del sistema
CREATE TABLE configuracion (
    id INT IDENTITY(1,1) PRIMARY KEY,
    clave VARCHAR(50) UNIQUE NOT NULL,
    valor VARCHAR(255) NOT NULL,
    descripcion TEXT,
    fecha_actualizacion DATETIME DEFAULT GETDATE()
);

-- Insertar datos iniciales
INSERT INTO provincias (nombre) VALUES 
('Distrito Nacional'),
('Santo Domingo'),
('Santiago'),
('La Vega'),
('San Cristóbal'),
('Puerto Plata'),
('Duarte'),
('Espaillat'),
('La Altagracia'),
('San Pedro de Macorís');

INSERT INTO municipios (provincia_id, nombre) VALUES 
(1, 'Santo Domingo Este'),
(1, 'Santo Domingo Norte'),
(1, 'Santo Domingo Oeste'),
(2, 'Boca Chica'),
(2, 'Los Alcarrizos'),
(2, 'Pedro Brand'),
(3, 'Santiago de los Caballeros'),
(3, 'Tamboril'),
(3, 'Villa Bisonó'),
(4, 'La Vega'),
(4, 'Jarabacoa'),
(4, 'Constanza');

INSERT INTO barrios (municipio_id, nombre) VALUES 
(1, 'Villa Duarte'),
(1, 'San Isidro'),
(1, 'Los Tres Ojos'),
(2, 'Villa Mella'),
(2, 'Sabana Perdida'),
(3, 'Palmarejo'),
(3, 'Herrera'),
(7, 'Cienfuegos'),
(7, 'Ensanche Espaillat'),
(7, 'La Joya');

INSERT INTO tipos_incidencia (nombre, icono, color) VALUES 
('Accidente de tránsito', 'car-crash', '#e74c3c'),
('Robo', 'mask', '#3498db'),
('Asalto', 'user-shield', '#9b59b6'),
('Pelea', 'fist-raised', '#f39c12'),
('Desastre natural', 'flood', '#2ecc71'),
('Incendio', 'fire', '#ff6b6b'),
('Inundación', 'water', '#3498db'),
('Interrupción de servicios', 'bolt', '#f1c40f'),
('Protesta', 'users', '#e67e22'),
('Otro', 'exclamation-triangle', '#95a5a6');

INSERT INTO configuracion (clave, valor, descripcion) VALUES 
('SITE_NAME', 'ReporterRD', 'Nombre del sitio web'),
('SITE_DESCRIPTION', 'Sistema de Reporte de Incidencias', 'Descripción del sitio web'),
('ITEMS_PER_PAGE', '10', 'Número de elementos por página'),
('REPORT_VALIDATION_REQUIRED', '1', '¿Requiere validación los reportes?'),
('MAX_FILE_SIZE', '5242880', 'Tamaño máximo de archivos subidos (5MB)'),
('ALLOWED_FILE_TYPES', 'jpg,jpeg,png,gif', 'Tipos de archivos permitidos');

-- Crear usuario administrador por defecto (contraseña: admin123)
INSERT INTO usuarios (nombre, email, password, rol, email_verificado) VALUES 
('Administrador', 'admin@reporterrd.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Crear algunos usuarios de prueba
INSERT INTO usuarios (nombre, email, password, rol, email_verificado) VALUES 
('Juan Pérez', 'juan@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reportero', 1),
('María Rodríguez', 'maria@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'validador', 1);

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_incidencias_fecha ON incidencias(fecha);
CREATE INDEX idx_incidencias_estado ON incidencias(estado);
CREATE INDEX idx_incidencias_provincia ON incidencias(provincia_id);
CREATE INDEX idx_incidencias_usuario ON incidencias(usuario_id);
CREATE INDEX idx_comentarios_incidencia ON comentarios(incidencia_id);
CREATE INDEX idx_correcciones_estado ON correcciones(estado);
CREATE INDEX idx_usuarios_email ON usuarios(email);
CREATE INDEX idx_notificaciones_usuario ON notificaciones(usuario_id);

GO

-- Procedimientos almacenados
CREATE PROCEDURE sp_ObtenerIncidenciasPorFiltro
    @provincia_id INT = NULL,
    @municipio_id INT = NULL,
    @tipo_id INT = NULL,
    @fecha_desde DATETIME = NULL,
    @fecha_hasta DATETIME = NULL,
    @estado VARCHAR(20) = NULL,
    @pagina INT = 1,
    @elementos_por_pagina INT = 10
AS
BEGIN
    DECLARE @offset INT = (@pagina - 1) * @elementos_por_pagina;
    
    SELECT 
        i.*,
        p.nombre as provincia_nombre,
        m.nombre as municipio_nombre,
        b.nombre as barrio_nombre,
        u.nombre as usuario_nombre,
        STUFF((
            SELECT ',' + ti.nombre
            FROM incidencia_tipos it
            INNER JOIN tipos_incidencia ti ON it.tipo_id = ti.id
            WHERE it.incidencia_id = i.id
            FOR XML PATH('')
        ), 1, 1, '') as tipos_nombre
    FROM incidencias i
    INNER JOIN provincias p ON i.provincia_id = p.id
    INNER JOIN municipios m ON i.municipio_id = m.id
    LEFT JOIN barrios b ON i.barrio_id = b.id
    INNER JOIN usuarios u ON i.usuario_id = u.id
    WHERE (@provincia_id IS NULL OR i.provincia_id = @provincia_id)
        AND (@municipio_id IS NULL OR i.municipio_id = @municipio_id)
        AND (@tipo_id IS NULL OR EXISTS (
            SELECT 1 FROM incidencia_tipos it 
            WHERE it.incidencia_id = i.id AND it.tipo_id = @tipo_id
        ))
        AND (@fecha_desde IS NULL OR i.fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR i.fecha <= @fecha_hasta)
        AND (@estado IS NULL OR i.estado = @estado)
    ORDER BY i.fecha DESC
    OFFSET @offset ROWS
    FETCH NEXT @elementos_por_pagina ROWS ONLY;
    
    -- Obtener el total de registros
    SELECT COUNT(*) as total
    FROM incidencias i
    WHERE (@provincia_id IS NULL OR i.provincia_id = @provincia_id)
        AND (@municipio_id IS NULL OR i.municipio_id = @municipio_id)
        AND (@tipo_id IS NULL OR EXISTS (
            SELECT 1 FROM incidencia_tipos it 
            WHERE it.incidencia_id = i.id AND it.tipo_id = @tipo_id
        ))
        AND (@fecha_desde IS NULL OR i.fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR i.fecha <= @fecha_hasta)
        AND (@estado IS NULL OR i.estado = @estado);
END
GO

CREATE PROCEDURE sp_ObtenerEstadisticas
    @fecha_desde DATETIME = NULL,
    @fecha_hasta DATETIME = NULL
AS
BEGIN
    -- Estadísticas por tipo de incidencia
    SELECT 
        ti.nombre as tipo,
        COUNT(it.incidencia_id) as cantidad
    FROM tipos_incidencia ti
    LEFT JOIN incidencia_tipos it ON ti.id = it.tipo_id
    LEFT JOIN incidencias i ON it.incidencia_id = i.id
    WHERE (@fecha_desde IS NULL OR i.fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR i.fecha <= @fecha_hasta)
        AND i.estado = 'validado'
    GROUP BY ti.nombre
    ORDER BY cantidad DESC;
    
    -- Estadísticas por provincia
    SELECT 
        p.nombre as provincia,
        COUNT(i.id) as cantidad
    FROM provincias p
    LEFT JOIN incidencias i ON p.id = i.provincia_id
    WHERE (@fecha_desde IS NULL OR i.fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR i.fecha <= @fecha_hasta)
        AND i.estado = 'validado'
    GROUP BY p.nombre
    ORDER BY cantidad DESC;
    
    -- Total de incidencias
    SELECT 
        COUNT(*) as total,
        SUM(i.muertos) as total_muertos,
        SUM(i.heridos) as total_heridos,
        SUM(i.perdidas) as total_perdidas
    FROM incidencias i
    WHERE (@fecha_desde IS NULL OR i.fecha >= @fecha_desde)
        AND (@fecha_hasta IS NULL OR i.fecha <= @fecha_hasta)
        AND i.estado = 'validado';
END
GO