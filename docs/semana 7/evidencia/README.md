# Evidencia — Semana 7 (ASII-27)

- Semana conceptual (sin runtime): no hay pruebas de ejecución.
- Evidencia verificable de diseño:
  1. Diagramas renderizados a PNG en `docs/diagrams/*.png` (editables en `*.puml`).
  2. Trazabilidad con los RF/RNF de la semana 2 documentada en cada análisis.
  3. El refactor antes/después se validó contra el código real de la caja `week-05`
     (`ReportController`, `ApiReporteController`, `FabricaExportadores`, `public/index.php`).

Comandos usados para la evidencia:

```bash
# render de diagramas (java 8 + plantuml)
java -jar plantuml.jar -tpng docs/asii-27/week-07/docs/diagrams/*.puml

# control de lineas por PR (regla 400)
git diff --stat <base> feature/asii-27-semana-07-componentes-refactor-lis671
```