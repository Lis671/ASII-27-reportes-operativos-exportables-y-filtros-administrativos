-- Esquema de la base de datos del Micro-HIS (SQLite).
-- Datos exclusivamente ficticios: solicitudes administrativas
-- operativas, sin ninguna información clínica ni identificable.

CREATE TABLE IF NOT EXISTS solicitudes_administrativas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    folio TEXT NOT NULL UNIQUE,
    departamento TEXT NOT NULL,
    estado TEXT NOT NULL,
    fecha_solicitud TEXT NOT NULL,
    tipo_solicitud TEXT NOT NULL
);
