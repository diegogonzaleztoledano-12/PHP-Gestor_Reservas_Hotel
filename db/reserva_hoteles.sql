-- 1. Creación de la Base de Datos
CREATE DATABASE IF NOT EXISTS reserva_hoteles;
USE reserva_hoteles;

-- 2. Tabla de Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    direccion VARCHAR(200)
) ENGINE=InnoDB;

-- 3. Tabla de Hoteles
CREATE TABLE IF NOT EXISTS hoteles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    direccion VARCHAR(200) NOT NULL,
    estrellas INT DEFAULT 3
) ENGINE=InnoDB;

-- 4. Tabla de Habitaciones
CREATE TABLE IF NOT EXISTS habitaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_hotel INT NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    precio_noche DECIMAL(10,2) NOT NULL,
    descripcion TEXT,
    UNIQUE (id_hotel, tipo),
    FOREIGN KEY (id_hotel) REFERENCES hoteles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Tabla de Reservas
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_habitacion INT NOT NULL,
    fecha_entrada DATE NOT NULL,
    fecha_salida DATE NOT NULL,
    precio_total DECIMAL(10,2),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_habitacion) REFERENCES habitaciones(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. INSERTS seguros (no duplican)
INSERT IGNORE INTO usuarios (usuario, password, email, direccion) VALUES 
('admin', 'admin', 'admin@hotel.es', 'Calle Mayor 1; Madrid'),
('juan85', '1234', 'juan@gmail.com', 'Av. Mediterráneo 4; Valencia');

INSERT IGNORE INTO hoteles (nombre, direccion, estrellas) VALUES 
('Hotel Sol y Nieve', 'Sierra Nevada S/N; Granada', 4),
('Resort Paraíso', 'Costa del Sol 22; Málaga', 5);

INSERT IGNORE INTO habitaciones (id_hotel, tipo, precio_noche) VALUES 
(1, 'Individual', 45.00),
(1, 'Doble', 75.50),
(2, 'Suite Lujo', 210.00),
(2, 'Doble Vistas', 115.00);

INSERT IGNORE INTO reservas (id,id_usuario, id_habitacion, fecha_entrada, fecha_salida, precio_total) VALUES
(1,1, 1, '2026-04-10', '2026-04-12', 90.00),
(2, 2,3, '2026-05-01', '2026-05-04', 226.50),
(3,2, 3, '2026-06-15', '2026-06-18', 630.00),
(4,2, 4, '2026-07-05', '2026-07-08', 345.00),
(5,1, 3, '2026-08-10', '2026-08-12', 420.00),
(6,2, 1, '2026-09-01', '2026-09-03', 90.00);

COMMIT;