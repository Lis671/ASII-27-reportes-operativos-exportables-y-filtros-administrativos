# ASII-27 - Semana 5

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** `Lis671`
**Módulo:** Reportes operativos exportables y filtros administrativos

## Propósito

Evolucionar el **mismo Micro-HIS** (semanas 3-4) hacia un diseño **cliente-servidor**
con **API REST**, evaluando la frontera de un posible microservicio de reportes.
Esta semana entrega: **contrato API** (especificación verificable) + **plan de issue,
rama, worktree y PR** + prototipo ejecutable del endpoint.

Se **no construye infraestructura de producción ni se divide el sistema**: la decisión de
migración es razonada y documentada con umbrales medibles (docs/02).

## Contrato API (resumen)

```http
GET /api/v1/reportes/operativos?desde=2026-01-01&hasta=2026-02-28&formato=csv
Authorization: Bearer <token>
X-Tenant-Id: 1
```

- `GET` idempotente y de solo lectura (reproducibilidad).
- Responde `200` (CSV o JSON), `400` request inválido, `401` sin token, `403` tenant no
  autorizado, `422` regla de dominio (`RANGO_INVALIDO`), `500` persistencia (sin detalle interno).
- Toda respuesta incluye `X-Request-Id` (observabilidad).

Detalle completo: `docs/01-contrato-api.md`.

## Ejecución

```bash
# base de prueba (schema + seed)
php scripts/init-db.php

# pruebas (incluye casos del contrato API)
php scripts/run-tests.php

# servidor de prototipo (api.php como router: todas las rutas pasan por el contrato)
php -S localhost:8080 docs/asii-27/week-05/public/api.php
# curl -H "Authorization: Bearer demo-tenant-1" -H "X-Tenant-Id: 1" \
#   "http://localhost:8080/api/v1/reportes/operativos?desde=2026-01-01&hasta=2026-02-28&formato=csv"
```

El token del prototipo es `demo-tenant-1` (tenant 1) o `demo-tenant-2` (tenant 2); no hay JWT real.
`public/index.php` sigue siendo el front de la web MVC de la semana 4 (`php -S localhost:8080 -t public`).

Para el contrato también se permite el adaptador InMemory (`ADAPTER_IN_MEMORY=1`).

## Estructura

```text
week-05/
├── README.md
├── config/  database/
├── bootstrap.php            (con seleccion de adaptador y fábrica del controlador API)
├── public/
│   ├── index.php            (web MVC, semana 4)
│   └── api.php              (REST /api/v1 — nuevo esta semana)
├── src/
│   ├── Application/  Domain/  Persistence/   (sin cambios de la semana 4)
│   └── Presentation/
│       ├── ReportController.php
│       ├── ApiReporteController.php          (nuevo: traduce excepciones a códigos HTTP)
│       └── Exportacion/ (CSV/JSON, OCP)
├── scripts/ (init-db, run-tests, demo)
└── docs/
    ├── 01-contrato-api.md
    ├── 02-migracion-microservicio.md
    ├── 03-issue-rama-worktree-pr.md
    └── diagrams/ (secuencia, contexto-api, migracion-decision)
```

## Evidencia

- `evidencia/test-run.txt` — casos del flujo + casos del contrato API (tenant, códigos 400/401/403/422/500, formatos).
- `evidencia/api-smoke.txt` — peticiones HTTP reales contra `php -S` con los códigos del contrato.
- `evidencia/` CSV y JSON generados por el endpoint del prototipo.