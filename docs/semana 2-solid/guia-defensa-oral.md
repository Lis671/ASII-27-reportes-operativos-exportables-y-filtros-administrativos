# Guía breve para la defensa oral — Semana 2 (OCP)

## Preguntas que debo poder responder sin depender de la IA

1. **¿Qué hacía mal el diseño "antes"?**
   `ReporteOperativoService` tenía un `if` por cada filtro y un
   `if/elseif` por cada formato de exportación dentro del mismo
   método `generar()`. Agregar un filtro o formato nuevo obligaba a
   modificar esa clase.

2. **¿Por qué eso es específicamente una violación de OCP y no solo
   "mal código"?**
   Porque el principio dice que las clases deben poder extenderse
   sin modificar su código ya existente. Aquí cada requisito nuevo
   forzaba a reabrir y editar una clase ya probada, con riesgo de
   romper lo que ya funcionaba.

3. **¿Cómo se aplicó OCP en el diseño "después"?**
   Se crearon dos interfaces (`FiltroReporte`, `ExportadorReporte`).
   `ReporteOperativoService` ahora recibe colecciones de esas
   interfaces por inyección de dependencias y solo pregunta "¿este
   filtro aplica a esta clave?" o "¿este exportador resuelve este
   formato?", sin conocer las clases concretas.

4. **¿Dónde queda declarado el catálogo de filtros/exportadores?**
   En `ReporteOperativoServiceProvider`, mediante `$this->app->tag()`
   y `$app->tagged()`. Es el único lugar que se toca para agregar un
   elemento nuevo al catálogo.

5. **¿Cómo demuestro que se puede extender sin modificar?**
   Con `FiltroPorTipoSolicitud.php` y `ExportadorExcel.php`: ambos se
   agregaron después de terminado el orquestador, y el commit que
   los agrega no modifica `Services/ReporteOperativoService.php`
   (verificable con `git log -p`).

6. **¿Qué relación tiene esto con DIP (inversión de dependencias)?**
   El orquestador (alto nivel) no depende de los filtros/exportadores
   concretos (bajo nivel); ambos dependen de las interfaces
   (abstracción). Esa inversión es lo que hace posible el OCP en este
   caso — el artículo fuente lo señala como una relación de apoyo,
   no como el mismo principio.

7. **¿Qué pasa si pido un formato no soportado?**
   `resolverExportador()` lanza `InvalidArgumentException` con el
   nombre del formato solicitado; no rompe el flujo de filtrado ya
   ejecutado (RF-06 / AC-05).

8. **Si me piden modificar un elemento en vivo, ¿qué podría hacer?**
   Ejemplos preparados:
   - Agregar un filtro `FiltroPorFolio` (por número de folio exacto):
     crear la clase implementando `FiltroReporte` y agregarla al
     arreglo `tag()` de filtros en el provider.
   - Cambiar el nombre de la clave de un filtro existente (por
     ejemplo `estado` → `estado_solicitud`) y mostrar que el cambio
     se hace en un solo lugar (`aplica()` del filtro concreto), sin
     tocar el orquestador.

## Lo que NO debo decir en la defensa

- No decir que "todo el código sigue SOLID": solo se trabajó y se
  puede justificar formalmente OCP (con apoyo de DIP) para este
  flujo específico.
- No presentar el nombre "OCP" como suficiente justificación sin
  poder explicar la relación causa-efecto entre el diseño y el
  principio.
