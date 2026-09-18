# Semana 7 — Contratos de entrada y salida de componentes (ASII-27)

Contratos de los componentes del diseño de la semana 7. Se expresan como port/interfaces para
que cada componente sea sustituible sin contagiar su tecnología (pruebas con InMemory, producción
con PDO).

## 1. Domain — puerto de datos fuentes

Interfaz `AdmissionRepository` (port; los datos fuentes pertenecen al HIS, consumo solo lectura `RF-11`).

| Método | Entrada | Salida | Regla / Nota |
|---|---|---|---|
| `admisionesEnRango` | `RangoFechas $rango`, `int $tenantId` | `list<Admission>` | Solo del tenant; orden determinístico (`admitted_at`, `id`) para `RF-10`. |

Regla de dominio en `RangoFechas`: `desde <= hasta`; si no → `DomainRuleViolation` (422 en API).

## 2. Application — caso de uso

| Componente | Entrada | Salida | Regla de negocio |
|---|---|---|---|
| `FiltrarReporteOperativo::ejecutar` | `FiltroReporteOperativo` (`desde`, `hasta`, `tenantId`, `formato`) | `TablaReporte` | Solo lectura; valida rango; proyección `ID,Paciente,Servicio,Ingreso,Egreso,Estado`; `RF-10` reproducible. |

## 3. Presentation — parseo de la petición

`RequestParser` (nuevo): traduce la petición HTTP a un DTO de aplicación.

| Método | Entrada | Salida | Reglas |
|---|---|---|---|
| `desdePeticion(array $query, string $tenantAutenticado)` | parámetros crudos (`desde`, `hasta`, `tipo`, `formato`) | `FiltroReporteOperativo` | Tenant **nunca** desde `query` (RNF-01); valores por defecto explícitos; formateo a `YYYY-MM-DD`. |

## 4. Presentation — escritura del reporte (interfaz de formato)

`RespuestaEscritura` (nuevo): un solo router de formato, reemplaza al `match` duplicado.

| Implementación | MIME / Disposicion | Cuerpo | Trazabilidad |
|---|---|---|---|
| `CsvEscritura` | `text/csv` + `attachment; filename="reporte-operativo.csv"` | CSV UTF-8 con BOM (RNF-07) | `RF-06` |
| `JsonEscritura` | `application/json` | `{ columnas, filas, total }` normalizado | `RF-04` (contrato API) |
| `PdfEscritura` (planeado) | `application/pdf` + `attachment` | tabla visible con filtros (RF-10) | `RF-05` |
| `ImpresionHtml` | `text/html` (vista imprimible) | tabla visible, minimalista | `RF-07` |

Reglas: el contenido exportado es exactamente lo visible en la tabla (`RF-10`); cada escritura
emite su `Content-Type`/disposición y cuerpo; el `X-Request-Id` se agrega a nivel de respuesta.

## 5. Presentation — vista HTML de la tabla

`VistaReporteOperativo::renderizar(TablaReporte $tabla): string`

| Estado | Salida |
|---|---|
| Vacía | mensaje «Sin resultados para el filtro indicado» + CTA volver a filtros (`RF-03`, `RNF-08`) |
| Llena | `<table>` con encabezados y filas escapadas (XSS), `htmlspecialchars`, total de registros |
| Error interno | página de error recuperable (no pierde filtros) |

Depende solo de `TablaReporte` (Domain); no conoce SQL ni Application.

## 6. Presentation — fábrica de formatos (OCP, RNF-10)

`FabricaExportadores::resolver(string $formato): RespuestaEscritura`

| Entrada | Salida |
|---|---|
| `csv` | `CsvEscritura` |
| `json` | `JsonEscritura` |
| `pdf` (planeado) | `PdfEscritura` |
| `print` | `ImpresionHtml` |
| desconocido | error de formato normalizado (400/422 según canal) |

Añadir un formato nuevo no modifica los existentes (Open/Closed).

## 7. Controladores (adaptadores delgados)

| Controlador | Entrada `->` | Salida `->` | Responsabilidad |
|---|---|---|---|
| `ReportController` (web) | `RequestParser` | `FiltrarReporteOperativo` + `VistaReporteOperativo` | traducir petición, elegir escritura, respuesta HTTP; sin HTML inline |
| `ApiReporteController` (REST) | `RequestParser` + token/tenant | `FiltrarReporteOperativo` + `RespuestaEscritura` | mapeo 200/400/401/403/422/500/501 + `X-Request-Id` |

Ambos sin SQL y sin reglas de negocio (verificación de la semana 4).

## 8. Frontend — contrato del endpoint

| Componente | Entrada | Salida | Nota |
|---|---|---|---|
| `FormFiltros` | `desde`, `hasta`, `tipo`, `tenant` | evento `generar(filtro)` | valida antes de llamar (errores en línea) |
| `TablaReporte` | datos JSON del endpoint | filas + total | estados carga/vacío/lleno |
| `FilaDetalle` | id de fila | detalle | `CU-08` |
| `AccionesExportar` | filtro + formato | descarga / `window.print()` | confirma «exporta lo visible» (`RF-10`) |
| HTTP | `Authorization` + `X-Tenant-Id` | JSON normalizado | contrato semana 5 |