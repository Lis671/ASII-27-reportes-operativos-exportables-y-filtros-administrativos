# Declaración de uso de Inteligencia Artificial

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Módulo:** 28 — Reportes operativos exportables y filtros administrativos
**Actividad:** Actividad integradora de arquitectura federada y persistencia (Semana 4)
**Alcance de esta declaración:** fase de documentación (especificación, ADR y diagramas). Se ampliará con una sección adicional cuando se agregue la implementación de código, según lo declarado en `README.md` de esta carpeta.

---

## Herramienta utilizada

Se utilizó Claude (Anthropic) como herramienta de apoyo durante la
elaboración de los artefactos de documentación de esta fase.

---

## Propósito del uso

La herramienta fue utilizada como apoyo para:

- Redactar `ESPECIFICACION.md` (problema, actores, historia de
  usuario, alcance/no alcance, reglas de negocio, criterios de
  aceptación y contratos consumidos/publicados) a partir de la
  asignación individual del módulo 28 en el documento de la
  actividad.
- Redactar `ADR-001-arquitectura.md`, tomando las decisiones de
  propietario CENTRAL/HOSPITAL, patrón Repository, PostgreSQL,
  transacción local, referencias UUID lógicas y comportamiento ante
  desconexión, adaptando el diseño ya trabajado en las Semanas 2 y 3
  a la arquitectura federada real del repositorio del equipo.
- Elaborar los seis diagramas PlantUML exigidos (casos de uso, clases
  de diseño, dos secuencias, componentes/capas dentro del SHI, y
  vista de datos ER), derivados del módulo asignado y no copiados
  del ER general de 42 entidades sin análisis.
- Organizar la estructura de carpetas (`docs/modulos/mod28/`) según
  la ruta exacta exigida por la consigna del curso.

---

## Prompts relevantes

Se realizaron consultas relacionadas con:

- Cómo ubicar el módulo de reportes operativos dentro de la
  arquitectura federada CENTRAL/HOSPITAL descrita en la consigna,
  incluyendo su comportamiento ante desconexión.
- Cómo diseñar una interfaz Repository orientada al lenguaje del
  caso de uso (no CRUD genérica) para este módulo específico.
- Cómo modelar, en el ER del módulo, el registro de auditoría de
  exportación exigido por la regla central obligatoria (filtros,
  orden, corte temporal, fecha de generación).
- Cómo representar en un diagrama de secuencia el rechazo de una
  regla de dominio (rango de fecha inválido) sin invocar el
  repositorio.

---

## Partes aceptadas y modificadas

Las propuestas generadas por la herramienta fueron revisadas por la
estudiante. Se aceptaron las que correspondían al alcance exacto del
módulo 28 tal como está definido en el apartado 14 de la consigna
(límite de datos HOSPITAL, regla central sobre filtros/orden/corte
temporal/fecha de generación/anti-inyección CSV, y evidencia mínima
de filtros combinados/cero resultados/equivalencia pantalla-archivo),
y se ajustaron nombres de clases y campos para mantener coherencia
con el dominio ficticio ya usado en las Semanas 2 y 3
(`solicitudes_administrativas`).

---

## Validación humana

La estudiante revisó que la especificación, el ADR y los cinco
diagramas describan el mismo flujo y la misma regla central, y que
ningún diagrama copie el ER general de 42 entidades sin derivarlo al
alcance específico del módulo. La estudiante es responsable de
renderizar los `.puml` a imagen, de verificar la coherencia con el
código real una vez implementado, y de completar `EVIDENCIA.md` con
evidencia de ejecución real antes de abrir el Pull Request.

---

## Responsabilidad

El contenido final presentado en esta carpeta fue revisado por la
estudiante, quien es responsable de comprender y poder explicar en
la defensa oral las decisiones de arquitectura representadas en
`ADR-001-arquitectura.md` y en los diagramas, incluyendo por qué la
interfaz Repository está ubicada en ese límite (apartado 11 de la
consigna).
