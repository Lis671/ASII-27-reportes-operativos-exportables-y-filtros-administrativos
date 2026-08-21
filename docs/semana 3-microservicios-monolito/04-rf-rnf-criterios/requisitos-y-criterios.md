# Requisitos y criterios de aceptación — Semana 3 (Micro-monolito en capas)

## ASII-27 — Reportes operativos exportables y filtros administrativos
**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Proceso:** Filtrado y exportación reproducible de un reporte operativo
**Enfoque:** Micro-HIS en PHP 8.2+ vanilla, separado en capas Presentation / Application / Domain / Persistence

---

## 1. Requisitos funcionales (RF)

| ID | Requisito |
|---|---|
| RF-01 | El sistema debe permitir filtrar solicitudes administrativas por rango de fecha, departamento, estado y tipo de solicitud, de forma combinable. |
| RF-02 | El sistema debe permitir exportar el resultado filtrado en al menos dos formatos (CSV y TXT), generados con funciones nativas de PHP. |
| RF-03 | El sistema debe exponer el mismo caso de uso desde al menos dos canales de entrada (CLI y HTTP) sin duplicar reglas de negocio. |
| RF-04 | Los mismos criterios de filtrado aplicados sobre los mismos datos deben producir el mismo conjunto de resultados exportados (reproducibilidad). |
| RF-05 | Un rango de fecha incoherente (fecha de inicio posterior a fecha de fin) debe rechazarse antes de consultar la base de datos. |
| RF-06 | Un formato de exportación fuera del catálogo soportado debe rechazarse con un mensaje comprensible, sin exponer detalles internos. |

## 2. Requisitos no funcionales (RNF)

| ID | Requisito | Relación con la separación en capas |
|---|---|---|
| RNF-01 | El Dominio (`Domain`) no debe tener ninguna dependencia hacia PDO, HTTP, ni hacia ninguna librería externa. | Es la definición operativa de "proteger el dominio de detalles de entrada y persistencia" que pide la actividad. |
| RNF-02 | Toda credencial o ruta de configuración debe leerse desde fuera del código fuente (variables de entorno o archivo `.env` no versionado). | Evita acoplar el Dominio/Application a un entorno concreto y evita filtrar secretos en el repositorio. |
| RNF-03 | Todo acceso a base de datos debe hacerse mediante sentencias PDO preparadas, nunca concatenando valores en el SQL. | Requisito técnico explícito de la actividad; también es la base de la protección contra inyección SQL. |
| RNF-04 | Un fallo de persistencia (`PDOException`) nunca debe llegar sin traducir a `Presentation`; debe convertirse en `ErrorPersistenciaException` antes de salir de `Persistence`. | Es la forma concreta en que el Dominio queda "protegido de detalles de persistencia": Application y Presentation nunca conocen el tipo de excepción del driver. |
| RNF-05 | El proyecto debe ejecutarse con `php` puro (CLI 8.2+), sin Composer ni ningún framework instalado. | Requisito técnico explícito: "ningún framework". |

## 3. Criterios de aceptación

- **AC-01 (filtrado combinado):** dado un conjunto de solicitudes ficticias, al filtrar por departamento y estado simultáneamente, el resultado contiene únicamente los registros que cumplen ambas condiciones.
- **AC-02 (exportación soportada):** al solicitar formato `csv` o `txt`, se genera el archivo correspondiente con encabezado y una fila por resultado.
- **AC-03 (regla de dominio — rango de fecha):** al construir `CriteriosFiltro` con `fecha_inicio` posterior a `fecha_fin`, se lanza `RangoFechaInvalidoException` **antes** de invocar el repositorio.
- **AC-04 (regla de dominio — formato no soportado):** al solicitar un formato fuera del catálogo (por ejemplo `docx`), se lanza `FormatoNoSoportadoException`.
- **AC-05 (error de persistencia):** con un doble de prueba que simula un fallo del repositorio, el caso de uso propaga `ErrorPersistenciaException` y **no** invoca al exportador.
- **AC-06 (reproducibilidad):** ejecutar el caso de uso dos veces con los mismos criterios sobre los mismos datos produce el mismo conjunto de folios exportados, en el mismo orden.
- **AC-07 (separación de capas):** ningún archivo bajo `src/Domain/` contiene las palabras `PDO`, `$_GET`, `$_POST` ni `header(` (verificable por inspección/búsqueda de texto).

## 4. Trazabilidad con la evidencia

| Criterio | Evidencia |
|---|---|
| AC-01 | `tests/Application/FiltrarYExportarReporteOperativoTest.php` → `prueba_camino_feliz_filtra_y_exporta` |
| AC-02 | `src/Persistence/Exportadores/ExportadorCsvArchivo.php`, `ExportadorTxtArchivo.php` + ejecución manual documentada en `03-evidencia/README.md` |
| AC-03 | `tests/Domain/CriteriosFiltroTest.php` → `prueba_rechaza_rango_de_fecha_invertido` |
| AC-04 | `tests/Domain/CriteriosFiltroTest.php` → `prueba_rechaza_formato_no_soportado` |
| AC-05 | `tests/Application/FiltrarYExportarReporteOperativoTest.php` → `prueba_error_de_persistencia_se_propaga_sin_detalle_de_driver` |
| AC-06 | `tests/Application/FiltrarYExportarReporteOperativoTest.php` → `prueba_los_mismos_criterios_producen_el_mismo_resultado` |
| AC-07 | Inspección directa de `src/Domain/*.php` (sin imports de PDO ni superglobales) |
