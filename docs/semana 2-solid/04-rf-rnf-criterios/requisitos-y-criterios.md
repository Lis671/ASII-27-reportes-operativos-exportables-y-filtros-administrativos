# Requisitos y criterios de aceptación — Semana 2 (OCP)

## ASII-27 — Reportes operativos exportables y filtros administrativos
**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Proceso:** Filtrado y exportación reproducible de un reporte operativo
**Principio SOLID aplicado:** Open/Closed (OCP)

---

## 1. Requisitos funcionales (RF)

| ID | Requisito |
|---|---|
| RF-01 | El sistema debe permitir aplicar uno o más filtros administrativos (rango de fecha, departamento, estado) a un reporte operativo antes de exportarlo. |
| RF-02 | El sistema debe permitir exportar el reporte filtrado en al menos dos formatos (CSV y PDF). |
| RF-03 | El sistema debe permitir incorporar un nuevo tipo de filtro administrativo sin modificar la clase que orquesta la generación del reporte. |
| RF-04 | El sistema debe permitir incorporar un nuevo formato de exportación sin modificar la clase que orquesta la generación del reporte. |
| RF-05 | Los mismos criterios de filtrado aplicados sobre los mismos datos deben producir el mismo conjunto de resultados y, por lo tanto, el mismo contenido exportado (reproducibilidad). |
| RF-06 | Ante un formato de exportación no registrado, el sistema debe informar el error mediante una excepción controlada, sin interrumpir de forma no controlada el flujo de filtrado ya ejecutado. |

## 2. Requisitos no funcionales (RNF)

| ID | Requisito | Relación con OCP |
|---|---|---|
| RNF-01 | Agregar un filtro administrativo o un formato de exportación nuevo debe implicar únicamente **crear una clase nueva** y **registrarla**, sin editar clases existentes ya probadas. | Es la definición operativa de OCP para este flujo: abierto a extensión, cerrado a modificación. |
| RNF-02 | Cada filtro y cada exportador debe poder probarse de forma aislada mediante pruebas unitarias, sin depender de la implementación de los demás filtros o exportadores. | Consecuencia directa de depender de abstracciones (interfaces) y no de implementaciones concretas. |
| RNF-03 | El orquestador (`ReporteOperativoService`) no debe contener referencias a nombres concretos de formato (`'csv'`, `'pdf'`, `'xlsx'`) ni de filtro en su lógica de control. | Evita reintroducir condicionales `if/elseif` por tipo, que es exactamente la violación de OCP identificada en el diseño "antes". |
| RNF-04 | El tiempo de respuesta de la exportación para un reporte de hasta 5 000 filas no debe degradarse de forma perceptible por la capa de abstracción agregada. | Verifica que aplicar OCP no introduzca sobrecosto relevante frente al diseño "antes". |

## 3. Criterios de aceptación

- **AC-01 (filtrado combinado):** Dado un reporte con datos ficticios, cuando se aplican simultáneamente los filtros de rango de fecha y departamento, entonces el conjunto de resultados contiene únicamente los registros que cumplen ambas condiciones.
- **AC-02 (exportación soportada):** Dado un formato soportado (`csv` o `pdf`), cuando se solicita la exportación de un reporte ya filtrado, entonces se genera el archivo correspondiente sin errores y con los mismos registros mostrados en pantalla.
- **AC-03 (extensión de filtro sin modificación):** Dado que se agrega la clase `FiltroPorTipoSolicitud` implementando `FiltroReporte` y se registra en `ReporteOperativoServiceProvider`, cuando se solicita un reporte con el criterio `tipo_solicitud`, entonces el filtro se aplica correctamente **sin que `ReporteOperativoService.php` haya sido modificado** (verificable comparando el diff del commit correspondiente).
- **AC-04 (extensión de formato sin modificación):** Dado que se agrega la clase `ExportadorExcel` implementando `ExportadorReporte` y se registra en el provider, cuando se solicita el formato `xlsx`, entonces se genera el archivo correspondiente **sin que `ReporteOperativoService.php` haya sido modificado**.
- **AC-05 (formato no soportado):** Dado un formato de exportación no registrado en el provider, cuando se solicita la exportación, entonces el sistema lanza `InvalidArgumentException` con un mensaje que identifica el formato solicitado, y el proceso de filtrado previamente ejecutado no se ve afectado.
- **AC-06 (reproducibilidad):** Dado el mismo conjunto de criterios de filtrado aplicado dos veces sobre los mismos datos, cuando se genera la exportación en ambos casos, entonces el contenido exportado es idéntico en ambas ejecuciones.

## 4. Trazabilidad con la evidencia

| Criterio | Evidencia |
|---|---|
| AC-01, AC-06 | `03-evidencia/tests/ReporteOperativoOcpTest.php` → `aplica_solo_el_filtro_cuya_clave_coincide`, `los_mismos_criterios_sobre_los_mismos_datos_producen_el_mismo_resultado_exportado` |
| AC-02, AC-04 | `03-evidencia/tests/ReporteOperativoOcpTest.php` → `resuelve_el_exportador_registrado_para_el_formato_solicitado` |
| AC-03, AC-04 | Comparación de commits: creación de `FiltroPorTipoSolicitud.php` / `ExportadorExcel.php` frente al commit de `ReporteOperativoService.php` (ver `git log -p` en `03-evidencia/README.md`) |
| AC-05 | `03-evidencia/tests/ReporteOperativoOcpTest.php` → `lanza_excepcion_controlada_si_el_formato_no_esta_registrado` |
