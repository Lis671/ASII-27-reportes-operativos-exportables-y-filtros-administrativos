# Contrato API — Reporte operativo (ASII-27)

Módulo: **reporte operativo exportable y filtros administrativos** de un HIS.
Este contrato especifica el flujo «filtrado y exportación reproducible de un reporte
operativo» como servicio REST. El prototipo vive en `public/api.php`.

## Identificación

- **Casa:** `GET /api/v1/reportes/operativos`
- **Uso:** consulta de admisiones filtradas por rango de fechas, aisladas por tenant,
  con salida reproducible (CSV o JSON).
- **Idempotente:** sí (solo lectura). **Reproducible:** orden determinístico
  (`admitted_at`, `id`).

## Parámetros de consulta (query string)

| Parámetro | Tipo | Requerido | Descripción |
|---|---|---|---|
| `desde` | `date` (YYYY-MM-DD) | sí | Inicio del rango (inclusive). |
| `hasta` | `date` (YYYY-MM-DD) | sí | Fin del rango (inclusive). |
| `formato` | `csv\|json` | no (default `json`) | Formato de salida. `pdf` y `print` quedan **planeados** en el contrato (no implementados esta semana). |

## Cabeceras de petición

| Cabecera | Requerido | Descripción |
|---|---|---|
| `Authorization: Bearer <token>` | sí | Token del usuario autenticado (roles `reportes:leer`). |
| `X-Tenant-Id: <entero>` | sí | Tenant cuyo reporte se consulta. Debe coincidir con el tenant del token. |

## Respuestas

### 200 — OK (formato CSV)
```http
Content-Type: text/csv; charset=utf-8
Content-Disposition: attachment; filename="reporte-operativo.csv"
X-Request-Id: 9c3f...
```
Cuerpo: CSV con BOM UTF-8, cabeceras `ID,Paciente,Servicio,Ingreso,Egreso,Estado`.

### 200 — OK (formato JSON)
```json
{ "columnas": ["ID","Paciente","Servicio","Ingreso","Egreso","Estado"],
  "filas": [ { "ID":"1", "Paciente":"Maria Lopez", ... } ],
  "total": 4 }
```

### 400 — petición mal formada
```json
{ "error": "request_invalido", "detail": "El parametro 'desde' es obligatorio." }
```

### 401 — sin credenciales
```json
{ "error": "no_autorizado", "detail": "Falta la cabecera Authorization." }
```

### 403 — tenant no autorizado
```json
{ "error": "tenant_no_permitido", "detail": "El tenant de la cabecera no coincide con el token." }
```

### 422 — regla de dominio
```json
{ "error": "rango_invalido", "detail": "Rango de fechas invalido: la fecha 'desde' no puede ser posterior a 'hasta'." }
```

### 500 — error de persistencia
```json
{ "error": "persistencia", "detail": "No fue posible consultar el reporte operativo." }
```

Toda respuesta incluye **`X-Request-Id`**: identifica de forma única cada petición en los
registros del servidor.

## Seguridad

- HTTPS en producción; el prototipo usa `php -S` solo para demostración local.
- Token Bearer con rol `reportes:leer`; el **tenant del token acota los datos** servidos
  (multi-tenant, RNF de aislamiento).
- Minimización: el reporte no expone datos clínicos no autorizados del paciente.

## Observabilidad

- `X-Request-Id` generado por petición, devuelto y logueado.
- Log estructurado por petición: método, ruta, `request_id`, `tenant`, `status`, duración.
- Consulta reproducible: mismo input → mismo output (orden determinístico).

## Resiliencia

- `GET` idempotente → reintentos seguros con backoff exponencial en el cliente.
- Indisponibilidad de la fuente se traduce a `500 persistencia` (nunca detalle interno)
  o `503` futuro.
- El endpoint es de **solo lectura**, no expone escritura.

## Consistencia

- Se lee una **proyección (snapshot)** del repositorio de datos compartido.
- Sin paginación en esta iteración (favorece reproducibilidad); se documenta como evolución posible.

## Propiedad de los datos

- La fuente canónica de admisiones pertenece al HIS (módulo de hospitalización/camas).
- Este módulo consume **solo lectura** vía `AdmissionRepository` y define su proyección
  «reporte operativo»; no escribe en datos ajenos.