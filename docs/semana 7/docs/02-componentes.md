# Semana 7 — Diagrama de componentes (ASII-27)

Flujo objetivo: «filtrado y exportación reproducible de un reporte operativo».
Los componentes se describen sobre el estado actual del Micro-HIS (caja `week-05`) y son el
target del refactor propuesto en `docs/04-refactor-antes-despues.md`.

## 1. Componentes backend (capas del Micro-HIS)

Diagrama: `docs/diagrams/componentes-backend.puml`.

```
┌────────────────────────────────────────────────────────────────────────┐
│ Presentation                                                          │
│   index.php (front web MVC)     api.php (REST, frente del contrato)    │
│   ReportController   ApiReporteController   (controladores delgados)   │
│   RequestParser            (parsea peticion -> FiltroReporteOperativo)│
│   FabricaExportadores  ->  RespuestaEscritura (CSV | JSON | PDF* | Print)│
│   VistaReporteOperativo   (renderiza tabla HTML: vacio/error/llena)      │
├────────────────────────────────────────────────────────────────────────┤
│ Application                                                          │
│   FiltrarReporteOperativo (caso de uso; traza a CU-03)                 │
│   DTO\FiltroReporteOperativo   (desde, hasta, tenantId, formato)       │
├────────────────────────────────────────────────────────────────────────┤
│ Domain                                                              │
│   Admission (value object)   AdmissionRepository (port)                │
│   RangoFechas (regla desde <= hasta -> DomainRuleViolation)            │
│   TablaReporte (proyeccion de solo lectura, ordenada)                  │
├────────────────────────────────────────────────────────────────────────┤
│ Persistence                                                        │
│   PdoAdmissionRepository        (sentencias preparadas, tenant aislado)│
│   InMemoryAdmissionRepository   (misma semantica, para pruebas)        │
│   SqliteConnection                                                    │
└────────────────────────────────────────────────────────────────────────┘
```

Dependencias (todas hacia adentro):
- `Presentation` depende de `Application` y de `Domain` (nunca de `Persistence`).
- `Application` depende de la interfaz `AdmissionRepository` (`Domain`), nunca de SQL.
- `Domain` no depende de ninguna otra capa.
- `Persistence` implementa el port `AdmissionRepository` (PDO e InMemory intercambiables).

Fronteras clave:
1. **UI/Persistencia separadas:** ningún controlador toca SQL; solo `PdoAdmissionRepository` y
   `InMemoryAdmissionRepository` conocen la fuente de datos (prueba de la semana 4).
2. **Exportación cerrada a cambios (OCP, RNF-10):** agregar un formato (p. ej. PDF de `RF-05`)
   implica añadir una nueva implementación de `RespuestaEscritura` sin tocar los formatos existentes.
3. **Tenant acotado (RNF-01):** el tenant llega desde el contexto autenticado (sesión/token), nunca
   por un parámetro de consulta, y aísla los datos servidos por el caso de uso.

## 2. Componentes frontend

Diagrama: `docs/diagrams/componentes-frontend.puml`.

```
┌────────────────────────────────────────────────────────────┐
│ UI (cliente)                                             │
│   ReporteOperativoApp  (pagina del modulo)                │
│     FormFiltros       (desde/hasta/tipo/tenant)           │
│     TablaReporte      (columnas + filas + estados)        │
│     Paginacion        (avance por paginas)                │
│     FilaDetalle       (detalle de un registro, CU-08)     │
│     AccionesExportar  (CSV | PDF* | Imprimir)             │
│     EstadoComponente  (carga/vacio/error/exitosa)         │
├────────────────────────────────────────────────────────────┤
│ Cliente HTTP gRPC/XMLHttp                               │
│   axios: GET /api/v1/reportes/operativos                  │
│   cabeceras: Authorization Bearer + X-Tenant-Id           │
└────────────────────────────────────────────────────────────┘
```

- La UI depende únicamente del **contrato JSON** del endpoint de la semana 5
  (`GET /api/v1/reportes/operativos`): columnas, filas, total o error normalizado.
- La impresión (`RF-07`) se resuelve con la vista imprimible del navegador
  (`ImpresionHtml`) sobre la misma `TablaReporte` visible.
- Estados manejados por la UI: carga, vacío, datos, error recuperable (mantiene filtros).

## 3. Secuencia del flujo principal

Diagrama: `docs/diagrams/secuencia-generar-reporte.puml`.

Participantes: Usuario, `RequestParser`, `FiltrarReporteOperativo`, `AdmissionRepository`,
`TablaReporte`, `FabricaExportadores` / `RespuestaEscritura`.

1. El usuario autenticado ingresa fecha desde/hasta y tipo de reporte.
2. `RequestParser` valida y construye `FiltroReporteOperativo` (tenant del contexto autenticado).
3. El caso de uso valida el rango (`RangoFechas`, regla desde ≤ hasta) y consulta
   `admisionesEnRango($rango, $tenantId)`.
4. Con las admisiones construye la proyección `TablaReporte` ordenada (reproducible, `RF-10`,
   orden determinístico `admitted_at`, `id`).
5. El controlador pide a `FabricaExportadores` la escritura del formato pedido
   (CSV/JSON hoy; PDF/impresión planeados) y se emite la respuesta con `X-Request-Id`.

Rutas de error: rango inválido → 422 (`RangoFechas` → `DomainRuleViolation`); persistencia → 500
sin detalle interno; formato no implementado → 501 (planeado); tenant no autorizado → 403.

## 4. Trazabilidad de dependencias del refactor

| Dependencia | Antes (week-05) | Después (propuesta) |
|---|---|---|
| Formato → escritura | `match` duplicado en 2 controladores | `FabricaExportadores` (única) → `RespuestaEscritura` |
| HTML de tabla | `renderizarHtml()` dentro de `ReportController` | `VistaReporteOperativo` separada |
| Tenant | desde `$_GET['tenant']` con default `'1'` | desde contexto autenticado (RequestParser) |
| PDF / impresión | 501 solo en API; error genérico en web | Puertos `PdfEscritura` / `ImpresionHtml` definidos en contrato |

Detalle en `docs/04-refactor-antes-despues.md`.