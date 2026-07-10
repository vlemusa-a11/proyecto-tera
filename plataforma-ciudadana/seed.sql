USE smart_city_lla;

INSERT INTO usuarios (nombre, apellido, rut, email, password_hash, rol) VALUES
('Tomás', 'Cartagena', '11.111.111-1', 'admin@losangeles.cl',
 '$2y$12$V/ocBDl6oQqVmU/bsQByoevJzSiU4D9E/ZoBcNIOY/AHnAqWnwJsy', 'admin');

INSERT INTO usuarios (nombre, apellido, rut, email, password_hash, rol) VALUES
('Victor', 'Lemus', '22.222.222-2', 'vecino@correo.cl',
 '$2y$12$V/ocBDl6oQqVmU/bsQByoevJzSiU4D9E/ZoBcNIOY/AHnAqWnwJsy', 'ciudadano');

INSERT INTO publicaciones (titulo, contenido, categoria, lugar, autor_id, fecha) VALUES
('Gran Feria Cultural de Primavera 2026', 'Este sábado 7 de junio celebramos nuestra tradicional Feria Cultural de Primavera en la Plaza de Armas. Habrá stands artesanales, música en vivo y gastronomía local.', 'Cultura', 'Plaza de Armas, Los Ángeles', 1, '2026-06-04 10:00:00'),
('Refuerzo de Rondas Nocturnas en Villa Alegre', 'A partir de esta semana se aumentará la frecuencia de rondas de Seguridad Ciudadana en el sector de Villa Alegre.', 'Seguridad', 'Villa Alegre', 1, '2026-06-10 09:00:00'),
('Torneo Comunal de Fútbol 2026', 'Inscripciones abiertas para el torneo comunal de fútbol amateur. Categorías infantil, juvenil y adulto.', 'Deportes', 'Estadio Municipal', 1, '2026-06-15 12:00:00');

INSERT INTO reportes (usuario_id, categoria, departamento, descripcion, direccion, latitud, longitud, estado) VALUES
(2, 'Obras', 'Dir. de Obras Municipales', 'Bache profundo de aproximadamente 40 cm de diámetro en la calzada. Peligroso para ciclistas y motociclistas.', 'Av. Ricardo Vicuña 430, frente al Banco Estado', -37.4700, -72.3500, 'En proceso'),
(2, 'Aseo y Ornato', 'Dir. de Aseo y Ornato', 'Basural clandestino acumulado hace más de dos semanas.', 'Calle Colo Colo esquina Freire', -37.4715, -72.3540, 'Pendiente'),
(2, 'Seguridad', 'Dir. de Seguridad Pública', 'Luminaria pública apagada hace varios días, sector oscuro y con poco tránsito peatonal.', 'Sector El Morro', -37.4680, -72.3470, 'Resuelto');

INSERT INTO votaciones (titulo, descripcion, categoria, fecha_cierre) VALUES
('¿En qué sector debería construirse la nueva plaza temática?', 'La Municipalidad tiene fondos del Gobierno Regional para construir una nueva plaza temática equipada. Necesitamos tu opinión para priorizar el sector con mayor necesidad.', 'Infraestructura', '2026-07-15');

INSERT INTO votacion_opciones (votacion_id, texto_opcion) VALUES
(1, 'Sector Centro'), (1, 'Sector La Serena'), (1, 'Villa Alegre');

INSERT INTO emprendedores (nombre_negocio, propietario, rubro, descripcion, sector, horario) VALUES
('Artesanías Kümen', 'Ana Rain Millao', 'Artesanía', 'Tejidos mapuche en lana natural, platería y cerámica artesanal. Técnicas ancestrales con diseños contemporáneos.', 'Centro', 'Lun-Sáb 10:00-18:30'),
('Cafetería La Ruca del Biobío', 'Pedro Lara Sandoval', 'Gastronomía', 'Café de especialidad con granos del sur de Chile. Desayunos, almuerzos y tortas artesanales.', 'Centro', 'Lun-Dom 08:00-21:00'),
('Huertos Orgánicos Los Ángeles', 'María Poblete Aranda', 'Agricultura', 'Producción orgánica de frutas, verduras y hierbas medicinales. Cajas de temporada con delivery semanal.', 'Sector Oriente', 'Mar-Sáb 09:00-14:00'),
('TechFix Computacionales', 'Felipe Soto Araya', 'Tecnología', 'Reparación de notebooks y computadores, venta de accesorios.', 'Centro', 'Lun-Vie 09:30-19:00'),
('Costura y Diseño Muñoz', 'Rosa Muñoz Pereira', 'Confección', 'Confección y arreglos de ropa a medida.', 'Villa Las Rosas', 'Lun-Vie 10:00-18:00');
