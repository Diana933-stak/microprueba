USE registro_retro_db;

INSERT INTO sprints (nombre, fecha_inicio, fecha_fin) VALUES
('Sprint 1', '2026-01-01', '2026-01-15'),
('Sprint 2', '2026-01-16', '2026-01-31');

INSERT INTO retro_items (sprint_id, categoria, descripcion, cumplida, fecha_revision) VALUES
(1, 'logro', 'Se entregó el módulo principal', NULL, NULL),
(1, 'accion', 'Automatizar pruebas de integración', 0, NULL),
(2, 'impedimento', 'Ambiente QA inestable', NULL, NULL),
(2, 'comentario', 'Mejorar comunicación del daily', NULL, NULL);
