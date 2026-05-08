CREATE DATABASE IF NOT EXISTS gimnasio;
USE gimnasio;

CREATE TABLE membresias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    cuota DECIMAL(10, 2) NOT NULL
);

CREATE TABLE miembros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    id_membresia INT,
    categoria VARCHAR(50), -- Equivalente a "genero"
    fecha_registro DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (id_membresia) REFERENCES membresias(id) ON DELETE SET NULL
);

-- Insertar algunos datos iniciales
INSERT INTO membresias (nombre, cuota) VALUES 
('Premium', 50.00), 
('Estándar', 30.00), 
('Básica', 20.00),
('Fin de Semana', 15.00),
('Estudiante', 25.00);

INSERT INTO miembros (nombre, id_membresia, categoria, fecha_registro) VALUES 
('Juan Pérez', 1, 'Musculación', '2024-01-15'),
('María García', 2, 'Cardio', '2024-02-10'),
('Carlos Rodríguez', 3, 'Yoga', '2024-03-05'),
('Lucía Fernández', 1, 'Crossfit', '2024-03-12'),
('Roberto Gómez', 4, 'Natación', '2024-03-20'),
('Elena Martínez', 5, 'Pilates', '2024-04-02'),
('Diego Sánchez', 2, 'Boxeo', '2024-04-10'),
('Sofía López', 3, 'Zumba', '2024-04-15');
