# Semana 7 — Refactor antes/después del punto de mayor acoplamiento (ASII-27)

## 1. Punto de mayor acoplamiento identificado

Analizando el Micro-HIS de la caja `week-05`, el acoplamiento más alto está en la
**negociación de formato y emisión de la respuesta**, distribuida entre los dos canales
(web y API) con responsabilidades mezcladas:

1. **Formato duplicado:** el `match ($formato)` sobre CSV/JSON existe en `ReportController`
   (web) y nuevamente en `ApiReporteController` (REST). Agregar un formato obliga a tocar dos
   controladores.
2. **HTML inline en el controlador:** `ReportController::renderizarHtml()` construye la`table`
   a base de `echo` (UI dentro de Presentation → controlador). `TablaReporte` se renderiza en el
   controlador, no en una vista.
3. **PDF e impresión sin puerto único:** en web, `pdf` cae al `default` («Formato no soportado»);
   en API, `pdf`/`print` responden `501`. No hay contrato único `RespuestaEscritura` para los
   `RF-05`/`RF-07`.
4. **Tenant desde el query:** `public/index.php` pasa `tenant` desde `$_GET` y `ReportController`
   aplica `(int)($tenant ?? '1')` como valor por defecto. Eso expone la selección de tenant al
   cliente (riesgo RNF-01) y es un falso valor «1» silencioso.
5. **Cura de errores dispar:** web responde `422` texto plano; API responde JSON con códigos
   completos. La semántica de errores no es consistente entre canales (`RNF-08`).

## 2. Antes (estado week-05)

Diagrama: `docs/diagrams/refactor-antes.puml`.

```
public/index.php ────────► ReportController ──► FiltrarReporteOperativo ──► AdmissionRepository
   accion=reporte            ├─ normaliza + tenant default '1' (!!)
   tenant en $_GET           ├─ match formato: csv|json|web  (HTML inline)
                             └─ error(): 422 texto plano

public/api.php ───────────► ApiReporteController ──► FiltrarReporteOperativo
   ruta /api/v1/...           ├─ match formato: csv|json (+501 pdf/print)
                              └─ errores JSON 400/401/403/422/500

FabricaExportadores ──► ExportadorCsv | ExportadorJson  (sin puerto para PDF/print)
```

Consecuencias medibles:
- El switch de formato está duplicado: 2 veces.
- Para añadir un formato nuevo se tocan: 2 controladores + fábrica.
- La UI (HTML) depende del controlador; no hay vista reutilizable para impresión.
- El tenant es elegible por `query` (no por contexto autenticado).

## 3. Después (refactor conceptual, sin ampliar el módulo)

Diagrama: `docs/diagrams/refactor-despues.puml`.

```
public/index.php / public/api.php ──► RequestParser ──► FiltroReporteOperativo
       (tenant desde contexto autenticado)

Controladores (delgados) ──► FiltrarReporteOperativo ──► AdmissionRepository
        │                            │                        └ Pdo | InMemory
        ▼                            ▼
   FabricaExportadores ──► RespuestaEscritura (CSV | JSON | PDF* | Print)
        │
        └── VistaReporteOperativo (HTML de tabla: vacio/error/llena)
```

Cambios concretos:

| Antes | Después | Justificación |
|---|---|---|
| `match($formato)` en 2 controladores | `FabricaExportadores::resolver()` único → `RespuestaEscritura` | DRY + un solo punto de selección de formato |
| HTML con `echo` dentro de `ReportController` | `VistaReporteOperativo::renderizar()` | SRP: la presentación HTML vive en una vista reutilizable (web e impresión) |
| `pdf` en web → error; en API → 501 | Puertos `PdfEscritura`/`ImpresionHtml` definidos en contrato (`RF-05`/`RF-07`) | Frontera de formato única; implementación futura sin romper OCP (`RNF-10`) |
| Tenant por `$_GET` con default `'1'` | `RequestParser` usando el tenant del contexto autenticado | Seguridad `RNF-01`; elimina el default silencioso |
| `CsvEscritura` con `Content-Disposition` en cada controlador | Emisión centralizada en la escritura | `RF-10`: lo exportado coincide con lo visible |
| Errores distintos por canal | Router de errores normalizado (200/400/401/403/422/500/501) | `RNF-08`: errores explícitos y consistentes |

## 4. Metricas y verificacion

| Metrica | Antes | Despues |
|---|---|---|
| Copias del switch de formato | 2 | 1 |
| Componentes a tocar para nuevo formato | 2 controles + fabrica | 1 (nueva escritura) |
| Dependencia UI-persistencia | Controlador con HTML y SQL lejanos pero mezclados | Solo contrato + vista |
| Origen del tenant | Query param | Contexto autenticado |
| Escritura PDF | Sin puerto (web roto, API 501) | Port definido (`PdfEscritura`) |
| Puntos a probar para formato CSV | 2 canales | 1 (`CsvEscritura`) |

**Verificacion trazable (semanas 13-15):** revision tecnica + prueba de OCP agregando `PdfEscritura`
sin modificar CSV/JSON; prueba de tenant por contexto (RNF-01); prueba de `RespuestaEscritura` por
formato con la misma `TablaReporte` para garantizar `RF-10`.

## 5. Alcance respetado

El refactor no amplía el módulo: reorganiza la presentación del flujo existente
(filtros administrativos, datos fuentes de admisiones, exportación CSV/PDF e impresión)
manteniendo `Application`, `Domain` y `Persistence` intactas y solo lectura (`RF-11`).