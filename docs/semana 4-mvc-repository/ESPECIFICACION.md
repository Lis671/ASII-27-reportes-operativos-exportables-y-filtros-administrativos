# Especificación — Módulo 28: Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Curso:** Análisis de Sistemas II — Código 037
**Actividad:** Actividad integradora de arquitectura federada y persistencia (Semana 4)
**Repositorio base del equipo:** https://github.com/compilations-teams/sistema-hospitalario-integrado-SistenasII-2026
**Rama planificada:** `feat/mod28-reportes-operativos-filtros`

> Este documento se preparó en el repositorio personal de la
> estudiante (`Lis671/ASII-27-...`) como borrador, en la ruta exacta
> que exige la consigna (`docs/modulos/mod28/`), para copiarse sin
> cambios de estructura al repositorio base del equipo al abrir la
> rama y el Pull Request en modo borrador.

---

## 1. Problema

Cada hospital de la red genera continuamente solicitudes
administrativas (compras, permisos, mantenimiento, etc.). El
personal administrativo necesita filtrar ese volumen de solicitudes
por criterios operativos y obtener un **reporte exportable** cuyo
contenido pueda auditarse después: qué filtros se usaron, en qué
orden, y con qué corte temporal, sin que el archivo pueda diferir de
lo que la pantalla mostró en su momento.

Este módulo pertenece por completo a **HOSPITAL**: los datos
operativos y su exportación se calculan sobre la base de datos local
del hospital que los origina. No se consolida ni se replica a
CENTRAL.

## 2. Actores

| Actor | Rol |
|---|---|
| **Personal administrativo (usuario autenticado del hospital)** | Aplica filtros, visualiza el resultado y solicita la exportación. |
| **Auditor / defensa oral** | Verifica que el archivo exportado coincide exactamente con lo filtrado. |
| **Módulo de identidad/autorización (CENTRAL — fuera de este módulo)** | Provee el actor autenticado (`central_user` + `hospital_membership`) referenciado por UUID lógico; este módulo no implementa autenticación, solo la consume como contrato. |

## 3. Historia de usuario

> Como personal administrativo de un hospital, quiero filtrar las
> solicitudes administrativas por rango de fecha, departamento,
> estado y tipo, y exportar el resultado a un archivo, para poder
> compartir y auditar exactamente el mismo conjunto de datos que vi
> en pantalla, sabiendo cuándo se generó.

## 4. Alcance

**Dentro del alcance (este módulo):**
- Filtrado combinable de solicitudes administrativas del hospital local (rango de fecha, departamento, estado, tipo de solicitud).
- Exportación reproducible del resultado filtrado a al menos un formato de archivo (CSV como formato principal).
- Registro de auditoría de cada exportación: filtros aplicados, orden, corte temporal, fecha de generación y usuario solicitante.
- Protección contra inyección de fórmulas en CSV (CSV formula injection).

**Fuera del alcance (otros módulos):**
- Autenticación y gestión de sesión (módulo 01 — Identidad CENTRAL).
- Evaluación de rol/membresía/`care_assignment` o `grant` (módulo 02 — Autorización clínica). Este módulo **consume** el resultado de esa evaluación, no la implementa.
- Auditoría federada cruzada (`cross_access_audit` en CENTRAL) — este módulo solo genera evidencia local (`local_access_audit`-equivalente) del propio evento de exportación.
- Cálculo de indicadores agregados o analítica (módulo 23 — Reportes y analytics básicos): este módulo exporta listados operativos filtrados, no calcula indicadores.

## 5. Reglas de negocio

| ID | Regla |
|---|---|
| **RN-01** | Un rango de fecha con `fecha_inicio` posterior a `fecha_fin` es inválido y se rechaza antes de consultar datos. |
| **RN-02** | Un formato de exportación fuera del catálogo soportado se rechaza con un mensaje comprensible. |
| **RN-03 (regla central obligatoria de la asignación)** | La exportación debe reflejar **exactamente** los filtros, el orden y el corte temporal visibles al momento de generarla; debe registrar su **fecha de generación**; y debe **escapar** cualquier valor que comience con `=`, `+`, `-` o `@` (u otro carácter que un lector de hojas de cálculo interprete como inicio de fórmula) para evitar inyección de fórmulas en CSV. |
| **RN-04** | Los datos filtrados y exportados pertenecen exclusivamente al hospital que origina la solicitud (propiedad HOSPITAL); no se consultan ni se mezclan datos de otro hospital, incluso si el cliente envía un identificador de hospital distinto. |
| **RN-05** | Cada exportación genera un registro de auditoría local inmutable (no se edita ni se elimina), asociado al usuario solicitante mediante UUID lógico. |

## 6. Criterios de aceptación

- **CA-01 (filtrado combinado):** al aplicar dos o más filtros simultáneamente, el resultado contiene únicamente los registros que cumplen todas las condiciones.
- **CA-02 (cero resultados):** un filtro que no coincide con ningún registro produce una exportación válida con encabezado y cero filas de datos, no un error.
- **CA-03 (equivalencia pantalla/archivo):** el conjunto de filas, columnas y orden mostrado en pantalla antes de exportar es idéntico al contenido del archivo exportado.
- **CA-04 (rango de fecha inválido):** `fecha_inicio` posterior a `fecha_fin` se rechaza antes de tocar la base de datos.
- **CA-05 (formato no soportado):** un formato fuera del catálogo se rechaza con un mensaje claro.
- **CA-06 (registro de auditoría):** toda exportación exitosa deja un registro con filtros, orden, corte temporal, fecha de generación y usuario solicitante.
- **CA-07 (anti-inyección CSV):** un valor de dato que comienza con `=`, `+`, `-` o `@` se exporta neutralizado (por ejemplo, con una comilla simple delante), nunca como fórmula ejecutable.
- **CA-08 (propiedad del dato):** una solicitud con un identificador de hospital distinto al del usuario autenticado no aparece en el resultado, aunque se envíe explícitamente en la petición.

## 7. Contratos que consume

| Contrato consumido | Módulo/propietario | Qué necesita este módulo de él |
|---|---|---|
| Identidad del actor autenticado (`central_user` + `hospital_membership` vigente) | Módulo 01 — Identidad CENTRAL (Brandon Aquino) | UUID lógico del usuario solicitante, para asociarlo al registro de auditoría de exportación. |
| Decisión de autorización (rol/permiso sobre el flujo de reportes) | Módulo 02 — Autorización clínica (Luis Aroche) | Confirmación de que el actor tiene permiso para generar el reporte antes de invocar el caso de uso; este módulo no reimplementa la evaluación de permisos. |

## 8. Contratos que publica

| Contrato publicado | Consumidores potenciales | Descripción |
|---|---|---|
| Evento de auditoría local de exportación (`reporte_exportado`) | Módulo 22 — Auditoría federada (si en una fase posterior se decide correlacionar auditoría local con `cross_access_audit` de CENTRAL) | Registro con actor, filtros, orden, corte temporal y fecha de generación. En el MVP de este módulo permanece local (HOSPITAL); no se sincroniza automáticamente a CENTRAL. |

## 9. Comportamiento ante desconexión de CENTRAL/red

Este módulo opera **enteramente sobre datos y lógica de HOSPITAL**.
El filtrado, la validación de reglas de dominio y la exportación no
requieren ninguna llamada a CENTRAL en el camino principal. La única
dependencia hacia fuera de HOSPITAL es el **UUID del actor
autenticado**, que ya debe estar resuelto por el módulo de identidad
antes de que este caso de uso se invoque (se recibe como dato de
entrada, no se resuelve en tiempo real contra CENTRAL dentro de este
flujo). En consecuencia, este módulo **continúa funcionando sin
degradación si CENTRAL o la red fallan**, siempre que el usuario ya
cuente con una sesión/autorización vigente resuelta previamente.
