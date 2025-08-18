-- Crear la base de datos (esto generará un error si la base de datos ya existe)
CREATE DATABASE IF NOT EXISTS tixart;

-- Seleccionar la base de datos
USE tixart;

-- Crear la tabla de usuarios (esto generará un error si la tabla ya existe)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear la tabla de eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_evento DATETIME NOT NULL,
    ubicacion VARCHAR(255) NOT NULL
-- Se agrego  la columna  imagen 
    ALTER TABLE eventos 
ADD COLUMN imagen VARCHAR(255) DEFAULT NULL AFTER ubicacion,
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
);

-- Si guardaste solo el nombre, préfixalo con images/
UPDATE eventos 
SET imagen = CONCAT('images/', imagen)
WHERE imagen NOT LIKE 'images/%' 
  AND imagen NOT LIKE 'http%' 
  AND imagen NOT LIKE '/%';

-- Crear la tabla de peliculas
CREATE TABLE IF NOT EXISTS peliculas (
    id_pelicula INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255) NOT NULL,
    hora TIME,
    fecha DATE
ALTER TABLE peliculas MODIFY imagen VARCHAR(255) DEFAULT NULL;

);

-- Crear la tabla de reservas
CREATE TABLE IF NOT EXISTS reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    nombre_pelicula VARCHAR(255) NOT NULL,
    fecha_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nombre_usuario VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    asientos_seleccionados TEXT,
    qr_code VARCHAR(255)
);

ALTER TABLE reservas ADD COLUMN id_pelicula INT; -- se agrego para ver si si funciona los asientos rojos

ALTER TABLE reservas 
MODIFY nombre_usuario VARCHAR(255) NULL,
MODIFY email VARCHAR(255) NULL,
MODIFY telefono VARCHAR(20) NULL;



-- Crear la tabla de reserva de asientos

CREATE TABLE asientos_reservados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asiento_id VARCHAR(10) NOT NULL,
    nombre VARCHAR(100),
    correo VARCHAR(100),
    telefono VARCHAR(20),
    fecha_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Crear un índice para búsqueda eficiente de las reservas por usuario
CREATE INDEX IF NOT EXISTS idx_usuario_reserva ON reservas(id_usuario);
CREATE INDEX IF NOT EXISTS idx_evento_reserva ON reservas(id_evento);
