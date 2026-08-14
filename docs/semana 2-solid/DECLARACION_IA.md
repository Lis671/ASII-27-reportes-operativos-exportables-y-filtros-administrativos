# Declaración de uso de Inteligencia Artificial

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Módulo:** ASII-27 — Reportes operativos exportables y filtros administrativos
**Actividad:** Semana 2 — Principio SOLID (OCP)

---

## Herramienta utilizada

Se utilizó Claude (Anthropic) como herramienta de apoyo durante la
elaboración de los artefactos de esta actividad.

---

## Propósito del uso

La herramienta fue utilizada como apoyo para:

- Redactar el diseño "antes" que evidencia la violación de OCP en el
  flujo de filtrado y exportación.
- Proponer la refactorización a interfaces (`FiltroReporte`,
  `ExportadorReporte`) y el registro extensible en el
  `ServiceProvider` de Laravel 12.
- Redactar los requisitos funcionales, no funcionales y criterios de
  aceptación asociados a OCP.
- Redactar las pruebas unitarias que evidencian la extensión sin
  modificación del orquestador.
- Elaborar los diagramas de clases (fuentes PlantUML) antes/después.
- Organizar y redactar la documentación de la Semana 2, incluyendo
  esta declaración y la guía de defensa oral.
- Obtener la cita textual exacta del principio Open/Closed desde la
  fuente obligatoria (MVP Cluster, *Diseño de software 2*).

---

## Prompts relevantes

Se realizaron consultas relacionadas con:

- Aplicación del principio OCP al flujo "filtrado y exportación
  reproducible de un reporte operativo" del módulo asignado.
- Diseño de un ejemplo "antes" que violara OCP de forma realista
  para el contexto de Laravel 12.
- Diseño de un ejemplo "después" que aplicara OCP mediante
  interfaces y un punto único de registro/extensión.
- Redacción de RF/RNF y criterios de aceptación verificables.
- Redacción de pruebas que evidenciaran la extensión sin modificar
  el orquestador.

---

## Partes aceptadas y modificadas

Las propuestas generadas por la herramienta fueron revisadas por la
estudiante. Se aceptaron aquellas partes que correspondían al
alcance de la actividad y al proceso ya modelado en la Semana 1, y
se ajustaron nombres de clases, campos y datos ficticios para
mantener coherencia con la documentación previa del módulo. Los
archivos `.php` y `.puml` se conservaron como fuentes editables.

---

## Validación humana

La estudiante revisó el diseño antes/después, la justificación de
responsabilidades y dependencias, los RF/RNF, los criterios de
aceptación y la correspondencia entre ellos y la evidencia (pruebas
y commits), antes de incorporarlos al repositorio. La estudiante es
responsable de ejecutar `php artisan test` en su entorno local con
Laravel 12 y de incorporar la captura de esa ejecución como evidencia
adicional antes de la entrega final.

---

## Responsabilidad

El contenido final presentado en el repositorio fue revisado por la
estudiante, quien es responsable de comprender y poder explicar en
la defensa oral las decisiones de diseño representadas en el código,
los diagramas y la documentación de esta actividad.
