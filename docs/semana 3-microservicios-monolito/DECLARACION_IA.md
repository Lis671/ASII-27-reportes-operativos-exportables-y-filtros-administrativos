# Declaración de uso de Inteligencia Artificial

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Módulo:** ASII-27 — Reportes operativos exportables y filtros administrativos
**Actividad:** Semana 3 — Microservicios y Monolito (Micro-HIS en capas)

---

## Herramienta utilizada

Se utilizó Claude (Anthropic) como herramienta de apoyo durante la
elaboración de los artefactos de esta actividad.

---

## Propósito del uso

La herramienta fue utilizada como apoyo para:

- Diseñar la separación en las cuatro capas exigidas (Presentation,
  Application, Domain, Persistence) para el proceso «filtrado y
  exportación reproducible de un reporte operativo», en PHP 8.2+
  vanilla, sin ningún framework.
- Redactar el código de la entidad, los value objects con reglas de
  dominio (`CriteriosFiltro`, `FormatoExportacion`), los puertos
  (interfaces), el caso de uso de Application, y las implementaciones
  de Persistence (PDO con sentencias preparadas y exportadores CSV/TXT).
- Redactar el autoload manual (`bootstrap.php`) y la raíz de
  composición, evitando cualquier dependencia de Composer o de un
  framework.
- Redactar un runner de pruebas mínimo sin framework de pruebas, y
  las pruebas de camino feliz, regla de dominio y error de
  persistencia (mediante dobles de prueba).
- Redactar los RF/RNF, criterios de aceptación, el diagrama de capas
  y la documentación de esta semana, incluyendo esta declaración y
  la guía de defensa oral.

---

## Prompts relevantes

Se realizaron consultas relacionadas con:

- Cómo iniciar un micro-monolito PHP vanilla con separación estricta
  de capas, sin introducir un framework ni Composer como
  dependencia obligatoria para ejecutar el proyecto.
- Cómo mantener el Dominio libre de dependencias hacia PDO y hacia
  superglobales de PHP ($_GET, $_POST).
- Cómo traducir una `PDOException` real a una excepción de dominio
  sin filtrar detalles del driver hacia capas superiores.
- Cómo diseñar pruebas de error de persistencia usando un doble de
  prueba en vez de forzar una base de datos real caída.

---

## Partes aceptadas y modificadas

Las propuestas generadas por la herramienta fueron revisadas por la
estudiante. Se aceptaron aquellas partes coherentes con el alcance
de la actividad y con el proceso ya modelado en semanas anteriores,
y se ajustaron nombres de clases, campos y datos ficticios para
mantener coherencia con la documentación previa del módulo (mismas
entidades administrativas usadas en la Semana 2). Todos los archivos
`.php`, `.sql` y `.puml` se conservaron como fuentes editables.

---

## Validación humana

La estudiante revisó la separación de capas, las reglas de dominio,
los RF/RNF, los criterios de aceptación y la correspondencia entre
ellos y la evidencia (pruebas y estructura de carpetas), antes de
incorporarlos al repositorio. Debido a que el entorno usado para
preparar este entregable no contó con un intérprete PHP disponible,
la estudiante es responsable de ejecutar
`php scripts/inicializar_bd.php` y `php tests/ejecutar_pruebas.php`
en su entorno local con PHP 8.2+ instalado, y de incorporar las
capturas de esa ejecución como evidencia adicional antes de la
entrega final.

---

## Responsabilidad

El contenido final presentado en el repositorio fue revisado por la
estudiante, quien es responsable de comprender y poder explicar en
la defensa oral las decisiones de diseño representadas en el código,
el diagrama de capas y la documentación de esta actividad.
