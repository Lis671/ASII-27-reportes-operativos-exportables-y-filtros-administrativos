# Evidencia — Semana 10 (ASII-27)

- Entrega conceptual de movilidad: sin runtime, evidencia de diseño.
- Evidencia verificable:
  1. **5 pantallas móviles** en ASCII (`docs/02-propuesta-responsive.md`) y en PNG
     (`docs/diagrams/m-01..m-05.png`, render PlantUML salt con código de salida 0).
  2. **Reglas de breakpoint** (xs/sm/md/lg) y de navegación/foco en
     `docs/03-breakpoints-y-navegacion.md`.
  3. **2 escenarios móviles** (export CSV offline y 403 PDF por rol) con decisiones de
     contenido y error en `docs/04-escenarios-moviles.md`.
  4. Cada regla traza a un hallazgo de la semana 9 (H-01..H-06) y a RF/RNF.

Comandos de render (reproducibles):

```powershell
Get-ChildItem docs/asii-27/week-10/docs/diagrams/*.puml |
  ForEach-Object { java -jar plantuml.jar -tpng $_.FullName }
```

> Nota: el render valida sintaxis; la revisión visual del PNG queda para el usuario/revisor
> (el modelo no puede inspeccionar imágenes).