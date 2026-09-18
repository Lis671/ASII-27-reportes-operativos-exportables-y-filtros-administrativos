# Evidencia — Semana 8 (ASII-27)

- Entrega conceptual de UX: sin runtime, no hay pruebas de ejecución.
- Evidencia de diseño verificable:
  1. **4 user flows por rol** renderizados a PNG (`user-flow-admin`, `user-flow-coordinador`,
     `user-flow-medico`, `user-flow-auditor`) + 1 de estados (`user-flow-estados`).
  2. **6 wireframes anotados** (`wf-01` a `wf-06`) en ASCII (en los docs) y en PNG (PlantUML salt).
  3. **Matriz de trazabilidad RF/RNF** por pantalla y estado (`docs/04-matriz-rf-rnf.md`).
  4. Los 11 `*.puml` renderizan sin errores (PlantUML `-tpng`, código de salida 0).

Comando de render:

```powershell
Get-ChildItem docs/asii-27/week-08/docs/diagrams/*.puml |
  ForEach-Object { java -jar plantuml.jar -tpng $_.FullName }
```

> Nota: el render valida sintaxis; la revisión visual del PNG queda para el usuario/revisor
> (el modelo no puede inspeccionar imágenes).