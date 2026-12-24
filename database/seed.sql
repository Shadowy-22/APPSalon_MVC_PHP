-- Datos de prueba de AppSalon. Todas las personas son inventadas.
-- La clave de todas las cuentas es demo1234.
USE appsalon;

INSERT INTO usuarios (nombre, apellido, email, password, telefono, admin, confirmado) VALUES
    ('Lucía', 'Ferreyra', 'admin@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', '1155550100', 1, 1),
    ('Pedro', 'Gómez', 'cliente@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', '1155550101', 0, 1),
    ('Martina', 'Sosa', 'martina@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', '1155550102', 0, 1);

INSERT INTO servicios (nombre, precio) VALUES
    ('Corte de Cabello Mujer', '90.00'),
    ('Corte de Cabello Hombre', '80.00'),
    ('Corte de Cabello Niño', '60.00'),
    ('Peinado Mujer', '80.00'),
    ('Peinado Hombre', '60.00'),
    ('Peinado Niño', '60.00'),
    ('Corte de Barba', '60.00'),
    ('Tinte Mujer', '300.00'),
    ('Uñas', '400.00'),
    ('Lavado de Cabello', '50.00');

-- Turnos para el día en que se cargan los datos, así el panel no aparece vacío.
INSERT INTO citas (fecha, hora, usuarioId) VALUES
    (CURDATE(), '10:30:00', 2),
    (CURDATE(), '15:00:00', 3);

INSERT INTO citas_servicios (citaId, servicioId) VALUES
    (1, 2),
    (1, 7),
    (2, 1),
    (2, 4),
    (2, 10);
