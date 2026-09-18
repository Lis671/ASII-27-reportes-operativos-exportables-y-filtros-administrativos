INSERT OR IGNORE INTO tenants (id, nombre, activo) VALUES
    (1, 'Hospital Central', 1),
    (2, 'Clinica Norte',    1);

INSERT OR IGNORE INTO admissions (id, tenant_id, paciente, servicio, admitted_at, discharged_at) VALUES
    (1, 1, 'Maria Lopez',  'Cardiologia',   '2026-01-05 08:10:00', '2026-01-12 11:00:00'),
    (2, 1, 'Juan Perez',   'Traumatologia', '2026-01-20 09:00:00', NULL),
    (3, 1, 'Ana Gomez',    'Cardiologia',   '2026-02-03 07:45:00', '2026-02-06 18:30:00'),
    (4, 2, 'Pedro Diaz',   'Pediatria',     '2026-01-10 10:00:00', '2026-01-11 09:00:00'),
    (5, 1, 'Luis Torres',  'Neurologia',    '2026-02-10 13:20:00', NULL),
    (6, 2, 'Carla Ruiz',   'Pediatria',     '2026-02-15 08:00:00', NULL);