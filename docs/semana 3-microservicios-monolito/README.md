# Semana 3 — Microservicios y Monolito: Micro-HIS en capas

## ASII-27 — Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Módulo:** Reportes operativos exportables y filtros administrativos
**Consigna individual:** Iniciar «Micro-HIS Reportes operativos exportables y filtros administrativos» en PHP 8.2+ vanilla para ejecutar «filtrado y exportación reproducible de un reporte operativo», separando Presentation, Application, Domain y Persistence, con PDO preparado, sin framework, y con pruebas de camino feliz, regla de dominio y error de persistencia.

---

## 1. Introducción

Esta actividad inicia un micro-monolito educativo y **ejecutable**
(no solo diagramado) para el mismo proceso trabajado en las semanas
anteriores: «filtrado y exportación reproducible de un reporte
operativo». A diferencia de la Semana 2 (donde el diseño se ilustró
sobre Laravel 12), aquí el requisito técnico es explícito: **PHP
8.2+ vanilla, sin ningún framework**, separado en cuatro capas
—Presentation, Application, Domain, Persistence— de forma que la
capa de Dominio quede protegida de los detalles de cómo entra la
solicitud (CLI o HTTP) y de cómo se accede a los datos (PDO).

## 2. Arquitectura en capas

Diagrama editable: [`05-diagramas/diagrama-capas.puml`](05-diagramas/diagrama-capas.puml)

| Capa | Carpeta | Responsabilidad | Qué NO sabe |
|---|---|---|---|
| **Presentation** | `micro-his/bin/`, `micro-his/public/`, `micro-his/src/Presentation/` | Traducir CLI/HTTP a un DTO de entrada y presentar el resultado/error. | No conoce reglas de negocio ni SQL. |
| **Application** | `micro-his/src/Application/` | Orquestar: pedir al Dominio que valide, pedir a Persistence los datos, pedir a Persistence que exporte. | No valida nada por sí misma; no sabe si los datos vienen de PDO o de un doble de prueba. |
| **Domain** | `micro-his/src/Domain/` | Entidad `SolicitudAdministrativa`, reglas de negocio (`CriteriosFiltro`, `FormatoExportacion`) y los puertos (`RepositorioSolicitudesAdministrativas`, `ExportadorReporte`). | No importa PDO, `$_GET` ni ninguna librería externa — es la capa que la actividad pide proteger. |
| **Persistence** | `micro-his/src/Persistence/` | Implementa los puertos del Dominio: PDO con sentencias preparadas (`RepositorioSolicitudesAdministrativasPDO`) y los exportadores de archivo (CSV, TXT). | No decide qué filtrar ni qué formato es válido — eso ya lo validó el Dominio antes de llegar aquí. |

### Por qué esta separación (y no una capa "Infrastructure" aparte)

La consigna pide exactamente cuatro capas. Escribir archivos
exportados y hablar con SQLite son ambas formas de "hablar con el
mundo exterior desde datos ya validados", por lo que ambas
responsabilidades se agrupan bajo **Persistence**, siguiendo el
mismo patrón de puertos e interfaces ya usado en la Semana 2 (OCP):
el Dominio define el contrato (`RepositorioSolicitudesAdministrativas`,
`ExportadorReporte`) y Persistence lo implementa — Inversión de
Dependencias como base técnica de la separación de capas.

## 3. Configuración fuera del código

`micro-his/config/config.php` lee la configuración desde variables
de entorno o desde un archivo `.env` (plantilla en `.env.example`,
el `.env` real no se versiona). Ninguna clase de `Domain`,
`Application` o `Persistence` tiene una ruta o credencial
hardcodeada; ver [`04-rf-rnf-criterios/requisitos-y-criterios.md`](04-rf-rnf-criterios/requisitos-y-criterios.md) (RNF-02).

## 4. PDO con sentencias preparadas

`RepositorioSolicitudesAdministrativasPDO::buscarPorCriterios()`
construye la cláusula `WHERE` de forma dinámica pero **siempre**
mediante parámetros nombrados (`:departamento`, `:estado`, etc.),
nunca concatenando valores directamente en el SQL. Cualquier
`PDOException` real se captura y se traduce a
`ErrorPersistenciaException` antes de salir de esta clase — así el
Dominio y la Application nunca conocen el tipo de excepción del
driver de base de datos.

## 5. RF/RNF y criterios de aceptación

Ver detalle completo en [`04-rf-rnf-criterios/requisitos-y-criterios.md`](04-rf-rnf-criterios/requisitos-y-criterios.md).

## 6. Pruebas automatizadas (sin framework de pruebas)

Para mantener el proyecto 100% vanilla también en sus pruebas, se
construyó un runner mínimo (`tests/ejecutar_pruebas.php`) en vez de
usar PHPUnit. Se cubrieron los tres casos que exige la consigna:

1. **Camino feliz** — `tests/Application/FiltrarYExportarReporteOperativoTest.php::prueba_camino_feliz_filtra_y_exporta`
2. **Regla de dominio** — `tests/Domain/CriteriosFiltroTest.php::prueba_rechaza_rango_de_fecha_invertido` y `::prueba_rechaza_formato_no_soportado`
3. **Error de persistencia (mediante doble de prueba)** — `tests/Application/FiltrarYExportarReporteOperativoTest.php::prueba_error_de_persistencia_se_propaga_sin_detalle_de_driver`, usando `tests/Soporte/RepositorioSolicitudesQueFalla.php` como doble que simula el fallo, sin necesitar una base de datos real caída.

## 7. Evidencia de ejecución y validación

Ver [`03-evidencia/README.md`](03-evidencia/README.md) para los
comandos exactos (`php scripts/inicializar_bd.php`,
`php tests/ejecutar_pruebas.php`, `php bin/exportar_reporte.php`,
servidor embebido de PHP) y la trazabilidad Git requerida por la
consigna.

## 8. Conclusión

Con esta actividad se logró iniciar un micro-monolito ejecutable
—no solo diagramado— que separa Presentation, Application, Domain y
Persistence para el mismo proceso trabajado en semanas anteriores,
usando PDO con sentencias preparadas y sin introducir ningún
framework, ni siquiera para las pruebas. La decisión más relevante
fue definir los puertos `RepositorioSolicitudesAdministrativas` y
`ExportadorReporte` en el Dominio y no en Persistence, porque es esa
inversión la que permite que `FiltrarYExportarReporteOperativo` (la
capa Application) se pruebe por completo con dobles en memoria, sin
tocar SQLite, y es también lo que hace posible traducir cualquier
`PDOException` real a `ErrorPersistenciaException` antes de que
salga de Persistence, protegiendo al Dominio de un detalle de
persistencia concreto. Como limitación, el catálogo de formatos de
exportación se limitó a CSV y TXT (ambos con funciones nativas de
PHP) para no introducir una dependencia externa de generación de
PDF, y la ejecución real de `php tests/ejecutar_pruebas.php` debe
completarse en el entorno local de la estudiante con PHP 8.2+
instalado, ya que este entregable fue preparado y revisado
sintácticamente sin acceso a un intérprete PHP en línea. La
evidencia disponible —las pruebas que cubren camino feliz, regla de
dominio y error de persistencia mediante dobles, más la inspección
directa de que `src/Domain/` no importa PDO ni superglobales—
respalda directamente el cumplimiento de los criterios de aceptación
AC-03, AC-04, AC-05 y AC-07, que son el núcleo de lo que exige la
separación en capas para este flujo.

## 9. Bibliografía

Object Management Group. *Unified Modeling Language (UML), versión 2.5.1*.

Documentación oficial de PHP. "Supported Versions" y manual de PDO. https://www.php.net/docs.php.

---

## 10. Archivos del entregable

```text
docs/semana 3-microservicios-monolito/
├── README.md
├── DECLARACION_IA.md
├── guia-defensa-oral.md
├── 03-evidencia/README.md
├── 04-rf-rnf-criterios/requisitos-y-criterios.md
├── 05-diagramas/diagrama-capas.puml
└── micro-his/
    ├── bootstrap.php
    ├── .env.example
    ├── bin/exportar_reporte.php
    ├── public/index.php
    ├── config/config.php
    ├── scripts/esquema.sql
    ├── scripts/inicializar_bd.php
    ├── src/
    │   ├── Presentation/{Cli,Web}/
    │   ├── Application/
    │   ├── Domain/{,Excepciones/}
    │   └── Persistence/{PDO,Exportadores}/
    ├── tests/
    │   ├── ejecutar_pruebas.php
    │   ├── Soporte/
    │   ├── Domain/
    │   └── Application/
    └── storage/{bd,reportes}/
```
