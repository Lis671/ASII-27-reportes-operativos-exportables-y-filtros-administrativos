# Semana 9 — Checklist de usabilidad (10 heurísticas de Nielsen) (ASII-27)

Evaluación por pantalla WF-01..WF-06 del módulo (diseño de la semana 8) → ✅ cumple / ⚠ parcial / ❌ no cumple.
Objeto: «filtrado y exportación reproducible de un reporte operativo».

| # | Heurística (Nielsen) | WF-01 | WF-02 | WF-03 | WF-04 | WF-05 | WF-06 | Comentario sobre el módulo |
|---|---|---|---|---|---|---|---|---|
| 1 | Visibilidad del estado del sistema | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Carga (WF-01), vacío (WF-02), éxito de exportación (WF-03) con feedback explícito |
| 2 | Coincidencia sistema-mundo real | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Términos administrativos: «admisiones», «ingreso», «egreso», «lo visible» |
| 3 | Control y libertad del usuario | ✅ | ⚠ | ⚠ | ✅ | ✅ | ✅ | WF-02 sin «deshacer» filtro; WF-03 sin volver al formulario sin recargar |
| 4 | Consistencia y estándares | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Mismo patrón de botones/errores en web y API (RNF-08) |
| 5 | Prevención de errores | ✅ | ✅ | ⚠ | ✅ | ⚠ | ✅ | WF-03 exportación no confirma formato antes de descargar; WF-05 403 a posteriori en vez de ocultar en origen |
| 6 | Reconocimiento más que recuerdo | ✅ | ✅ | ⚠ | ✅ | ✅ | ✅ | WF-03: el usuario debe recordar el formato pedido; no hay memoria de la última exportación |
| 7 | Flexibilidad y eficiencia de uso | ⚠ | ✅ | ⚠ | ✅ | ✅ | ⚠ | Sin atajos de teclado ni búsqueda directa; paginación «1 2 3» sin salto rápido |
| 8 | Diseño estético y minimalista | ✅ | ✅ | ⚠ | ✅ | ✅ | ✅ | WF-03 con información densa (nota «lo visible» + 3 formatos) |
| 9 | Ayudar a reconocer/recuperarse de errores | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | Errores 422/403/500 con mensaje explícito y filtros conservados (RNF-08) |
| 10 | Ayuda y documentación | ⚠ | ✅ | ✅ | ✅ | ✅ | ✅ | Sin ayuda contextual en filtros (significado de «tipo» de reporte) |

**Resumen:** los 6 hallazgos (H-01..H-06) de `docs/04-hallazgos-y-backlog.md` provienen de las
celdas `❌`/`⚠` críticas: color como único canal de error/permiso, orden de foco sin saltos,
paginación no percibible, confirmación de exportación débil, 403 tardío y objetivos táctiles
pequeños en acciones secundarias.