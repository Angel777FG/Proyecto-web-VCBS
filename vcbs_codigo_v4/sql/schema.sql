CREATE DATABASE IF NOT EXISTS vcbs CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE vcbs;

DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS barberos;
DROP TABLE IF EXISTS administradores;
DROP TABLE IF EXISTS clientes;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    fecha_registro DATE NOT NULL
);

CREATE TABLE barberos (
    id_barbero INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    especialidad VARCHAR(100),
    horario TEXT
);

CREATE TABLE administradores (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    duracion_min INT NOT NULL
);

CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_barbero INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('pendiente','confirmada','cancelada','finalizada') DEFAULT 'pendiente',
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero),
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio),
    UNIQUE (id_barbero, fecha, hora)
);

INSERT INTO clientes (nombre, apellido, correo, telefono, password_hash, fecha_registro)
VALUES 
('Cliente', 'Prueba', 'cliente@test.com', '999999999', '$2y$10$uCQSor1tAxQ.xT1QAvZ1LOXIdLfgOHtDDHy.AuESI/4ptw.vvUU1m', CURDATE()),
('María', 'González', 'maria@test.com', '988888888', '$2y$10$uCQSor1tAxQ.xT1QAvZ1LOXIdLfgOHtDDHy.AuESI/4ptw.vvUU1m', CURDATE());

INSERT INTO administradores (nombre, correo, password_hash)
VALUES ('Administrador', 'admin@test.com', '$2y$10$uCQSor1tAxQ.xT1QAvZ1LOXIdLfgOHtDDHy.AuESI/4ptw.vvUU1m');

INSERT INTO barberos (nombre, apellido, correo, password_hash, especialidad, horario)
VALUES
('Carlos', 'Muñoz', 'carlos@test.com', '$2y$10$uCQSor1tAxQ.xT1QAvZ1LOXIdLfgOHtDDHy.AuESI/4ptw.vvUU1m', 'Corte clásico y degradado', 'Lunes a sábado 09:00-20:00'),
('Diego', 'Rojas', 'diego@test.com', '$2y$10$uCQSor1tAxQ.xT1QAvZ1LOXIdLfgOHtDDHy.AuESI/4ptw.vvUU1m', 'Barba y perfilado', 'Lunes a viernes 10:00-19:00');

INSERT INTO servicios (nombre, descripcion, precio, duracion_min)
VALUES
('Corte de cabello', 'Corte masculino tradicional o moderno.', 8000, 30),
('Arreglo de barba', 'Perfilado y arreglo completo de barba.', 5000, 20),
('Corte + barba', 'Combo completo de corte y barba.', 12000, 45);

INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, estado)
VALUES
(1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 'pendiente'),
(2, 1, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '12:00:00', 'confirmada'),
(1, 2, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '15:00:00', 'pendiente');
