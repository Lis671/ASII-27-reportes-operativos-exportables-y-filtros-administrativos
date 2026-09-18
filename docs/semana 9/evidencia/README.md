# Evidencia — Semana 9 (ASII-27)

- Entrega conceptual de evaluación: sin runtime, evidencia basada en el diseño de la semana 8.
- La evidencia de los hallazgos se puede reproducir:
  1. **Revisar los wireframes** de `week-08/docs/03-wireframes.md` (WF-01..WF-06) y los user
     flows de `week-08/docs/02-user-flows.md` contra cada celda del checklist.
  2. **Auditoría axe (H-01/H-02):** ejecutar axe-core sobre el prototipo de la semana 11 y
     confirmar que los criterios 1.4.1 y 2.4.x no tienen violaciones en WF-02/WF-05.
  3. **Recorrido por teclado (H-02):** usar el prototipo navegable de la semana 11
     (index.html) realizando filtro → tabla → exportar CSV solo con Tab/Enter/Escape.
  4. **Prueba de permisos (H-05):** en el prototipo, con rol Médico intentar forzar la ruta de
     exportación PDF y verificar respuesta 403 con texto de ayuda.
  5. **Orden y paginación (H-03):** poblar el prototipo con ≥ 35 filas y verificar paginador
     «N de M» y salto a la última página.

Comandos/referencias de verificación (semana 11):

```bash
# abrir prototipo
start docs/asii-27/week-11/prototipo/index.html
# captura desktop (1440x900) y movil (390x844) via Chrome headless
"C:/Program Files/Google/Chrome/Application/chrome.exe" --headless=new --disable-gpu --screenshot=out.png --window-size=1440,900 --virtual-time-budget=1500 "file:///.../index.html#..."
```