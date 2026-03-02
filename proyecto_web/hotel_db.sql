CREATE DATABASE hotel_db;
USE hotel_db;

CREATE TABLE reservaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    tipo_habitacion VARCHAR(50),
    numero_habitacion INT,
    fecha_entrada DATE,
    fecha_salida DATE,
    numero_huespedes INT,
    precio_total DECIMAL(10,2),
    metodo_pago VARCHAR(50),
    estado_reservacion VARCHAR(50)
);

INSERT INTO reservaciones 
(nombre_cliente, email, telefono, tipo_habitacion, numero_habitacion, fecha_entrada, fecha_salida, numero_huespedes, precio_total, metodo_pago, estado_reservacion)
VALUES
('Juan Pérez', 'juan@mail.com', '2221111111', 'Suite', 101, '2026-03-01', '2026-03-05', 2, 5000.00, 'Tarjeta', 'Confirmada'),
('Ana López', 'ana@mail.com', '2222222222', 'Individual', 102, '2026-03-02', '2026-03-04', 1, 2000.00, 'Efectivo', 'Pendiente'),
('Carlos Ruiz', 'carlos@mail.com', '2223333333', 'Doble', 103, '2026-03-10', '2026-03-15', 3, 7000.00, 'Transferencia', 'Confirmada'),
('María Torres', 'maria@mail.com', '2224444444', 'Suite', 104, '2026-03-12', '2026-03-16', 2, 8000.00, 'Tarjeta', 'Cancelada'),
('Luis Gómez', 'luis@mail.com', '2225555555', 'Individual', 105, '2026-03-20', '2026-03-22', 1, 1800.00, 'Efectivo', 'Confirmada');