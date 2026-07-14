-- 1. Crear la base de datos de prueba
CREATE DATABASE IF NOT EXISTS unefa_prueba;
USE unefa_prueba;

-- 2. Crear la tabla de usuarios siguiendo la estructura del Dashboard
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insertar datos de prueba (12 usuarios para verificar que el LIMIT de 10 funcione)
INSERT INTO usuarios (usuario, email, creado_en) VALUES
('admin', 'admin@unefa.edu.ve', '2026-07-10 08:00:00'),
('carlos_mendoza', 'carlos@gmail.com', '2026-07-11 09:15:00'),
('maria_silva', 'maria.silva@hotmail.com', '2026-07-11 10:30:00'),
('ana_unefa', 'ana.profesora@unefa.edu.ve', '2026-07-12 14:00:00'),
('pedro_perez', 'pedro.perez@outlook.com', '2026-07-12 16:45:00'),
('juan_dev', 'juan.desarrollador@gmail.com', '2026-07-13 07:00:00'),
('luis_optimizador', 'luis.estudiante5@unefa.edu.ve', '2026-07-13 11:20:00'),
('seguridad_estudiante3', 'seguridad@unefa.edu.ve', '2026-07-13 12:00:00'),
('dba_estudiante1', 'dba.master@unefa.edu.ve', '2026-07-13 13:10:00'),
('interfaz_estudiante4', 'ux.ui@unefa.edu.ve', '2026-07-13 14:00:00'),
('usuario_prueba1', 'prueba1@test.com', '2026-07-13 15:30:00'),
('usuario_prueba2', 'prueba2@test.com', '2026-07-13 16:00:00');