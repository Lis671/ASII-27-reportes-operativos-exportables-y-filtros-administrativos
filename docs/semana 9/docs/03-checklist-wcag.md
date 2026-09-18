# Semana 9 — Checklist de accesibilidad WCAG 2.1 AA (ASII-27)

Criterios aplicados al flujo UX de la semana 8 (WF-01..WF-06 y user flows por rol).
Enfoque pedido por el cuadro: teclado, foco, contraste, etiquetas, mensajes y prevención de errores.

| Criterio | WCAG | Estado | Evidencia / detalle en el módulo |
|---|---|---|---|
| Atajo de teclado | 2.1.1 | ⚠ | No definido: el diseño no especifica `skip-link` ni orden de tabulación en WF-01 |
| Foco visible | 2.4.7 | ⚠ | Sin especificación de indicador de foco 2:1 en botones Exportar/Imprimir (WF-03) |
| Orden del foco | 2.4.3 | ✅ | Flujo lineal definido: filtros → tabla → acciones → paginación (WF-01/WF-06) |
| Contraste del texto | 1.4.3 | ⚠ | Estados de error/vacío (WF-02) con rojo/gris sin confirmar ratio ≥ 4.5:1 sobre el fondo |
| Contraste de componentes y estados | 1.4.11 | ⚠ | Badges de estado de la tabla (Alta/…) y botones secundarios sin borde de alto contraste |
| No solo color | 1.4.1 | ❌ | El error 403 (WF-05) y el vacío (WF-02) se comunican con color/ícono sin un mensaje de texto asociable (`role="alert"` ausente) |
| Etiquetas e instrucciones | 3.3.2 | ✅ | Campos con `<label>`; indicación «desde fecha ≤ hasta fecha» |
| Identificación de errores | 3.3.1 | ✅ | Errores por campo vinculados al input (422 rango inválido; mensaje por campo) |
| Prevención de errores | 3.3.4 | ⚠ | No hay confirmación previa a la exportación (CSV se descarga al instante); la restricción por rol se descubre al intentar (403) |
| Re-escucha del usuario (pausar/ocultar/parar) | 2.2.2 | ✅ | Toasts de éxito/error estáticos, sin parpadeo ni auto-ocultado agresivo |
| Navegable por encabezados y secciones | 2.4.6 | ✅ | Jerarquía de encabezados definida (módulo → secciones → tabla) |
| Objetivos de tamaño mínimo | 2.5.5 | ⚠ | Acciones secundarias (salto de página, detalle) sin tamaño ≥ 24×24 px en el diseño |

**Conclusión:** 6 hallazgos derivan de las filas `❌`/`⚠` relevantes y se documentan con
evidencia y corrección verificable en `docs/04-hallazgos-y-backlog.md`.