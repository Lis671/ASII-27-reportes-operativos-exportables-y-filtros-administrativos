PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS tenants (
    id     INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL UNIQUE,
    activo INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS admissions (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    tenant_id     INTEGER NOT NULL REFERENCES tenants(id),
    paciente      TEXT NOT NULL,
    servicio      TEXT NOT NULL,
    admitted_at   TEXT NOT NULL,
    discharged_at TEXT
);

CREATE INDEX IF NOT EXISTS idx_admissions_tenant_rango
    ON admissions (tenant_id, admitted_at, id);