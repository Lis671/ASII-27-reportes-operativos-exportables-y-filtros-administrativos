# Cliente-servidor, microservicios y migración razonada (ASII-27)

## Diseño cliente-servidor

El micro-HIS se expone como **servidor** (API REST en `public/api.php`) y un cliente
(navegador o script) consume los recursos con `GET /api/v1/reportes/operativos`.

- *Cliente*: no conoce SQL ni el repositorio; solo conoce la URL, sus parámetros y
  cabeceras del contrato.
- *Servidor*: front controller REST → `ApiReporteController` → caso de uso
  `FiltrarReporteOperativo` → `AdmissionRepository` (adaptador PDO/InMemory).

Diagrama de interacción: `docs/diagrams/secuencia-cliente-servidor.puml`.

## Frontera de microservicio evaluada

Candidato natural: **«servicio de reportes operativos»** como despliegue independiente
solo de lectura, consumiendo el repositorio canónico de admisiones.

### Propiedad de datos
- El repositorio canónico de admisiones es **propiedad del HIS** (hospitalización/camas).
- El servicio de reportes posee **su proyección** «reporte operativo» (derivada, solo lectura).

### Comunicación
- Entre el cliente y el servicio: HTTP REST con el contrato de `docs/01-contrato-api.md`.
- Entre el servicio y la fuente: interfaz `AdmissionRepository` (PDO hoy, InMemory en
  pruebas); un cambio a HTTP/gRPC se aísla en el adaptador.

### Seguridad
- Token Bearer con rol `reportes:leer`; scoping por `X-Tenant-Id` verificado contra el token.

### Resiliencia
- Lectura idempotente; tiempo de espera acotado en el cliente; reintentos con backoff.

### Observabilidad
- `X-Request-Id` por petición; log estructurado; consulta reproducible por tenant+rango.

### Consistencia
- Snapshot de lectura con orden determinístico → el mismo input produce el mismo reporte.

## Decisión de migración (justificación medible)

**Se mantiene el monolito modular; no se divide esta semana.** Criterios:

| Criterio | Estado actual | Umbral para extraer el servicio |
|---|---|---|
| Carga esperada | < 10 RPS en el módulo (prototipo/curso) | > 100 RPS sostenidos |
| Latencia | p99 < 300 ms (lectura SQLite acotada) | p99 > 1500 ms |
| Cadencia de despliegue | 1 despliegue/módulo por semana | > 2 despliegues independientes por semana |
| Aislamiento por tenant | Ya centralizado en el repositorio | — |
| Acoplamiento de esquema | Single-tenant read-only | Escritura compartida con otro módulo |

Justificación narrativa: el flujo es **solo lectura** y de baja contención; el costo de
operar un servicio adicional (red, descubrimiento, observabilidad duplicada) no se recupera
hoy. La frontera queda **identificada** (paquete `Presentation`→`api.php`), de modo que
cuando un umbral se active, la extracción es mecánica: mover la proyección a su propio
contenedor sin cambiar el contrato.

Diagrama de la decisión: `docs/diagrams/migracion-decision.puml`.

## Alcance medido y entregado

- Prototipo REST funcional: `GET /api/v1/reportes/operativos` (CSV/JSON).
- CSV/JSON verificados por pruebas (`scripts/run-tests.php`).
- `pdf`/`print` **planeados** en el contrato (OCP de la semana 2); no se implementan para
  no inflar el prototipo sin librerías.