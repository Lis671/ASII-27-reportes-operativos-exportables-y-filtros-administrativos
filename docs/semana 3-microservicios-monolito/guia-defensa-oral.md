# Guía breve para la defensa oral — Semana 3 (Micro-monolito en capas)

## Preguntas que debo poder responder sin depender de la IA

1. **¿Por qué cuatro capas y no más o menos?**
   Porque la consigna las exige: Presentation (CLI/HTTP), Application
   (orquesta), Domain (reglas + puertos) y Persistence (PDO +
   exportadores). Cada capa tiene una única razón para cambiar.

2. **¿Cómo sé que el Dominio está realmente protegido de PDO y de
   HTTP?**
   Ninguna clase dentro de `src/Domain/` importa `\PDO`, usa
   `$_GET`/`$_POST`, ni llama `header()`. Puedo abrir cualquier
   archivo de esa carpeta y mostrar que no hay ninguna de esas
   referencias (criterio AC-07).

3. **¿Dónde vive la regla "fecha_inicio no puede ser posterior a
   fecha_fin"?**
   En `Domain\CriteriosFiltro::crear()`. Se valida ahí — no en el
   controlador CLI, no en el controlador web, no en el repositorio
   — para que la regla sea la misma sin importar el canal de
   entrada.

4. **¿Qué pasa si PDO falla de verdad (por ejemplo, el archivo
   SQLite no existe o está bloqueado)?**
   `RepositorioSolicitudesAdministrativasPDO` captura la
   `PDOException` y lanza `ErrorPersistenciaException` en su lugar.
   Application y Presentation nunca ven el tipo de excepción real
   del driver — solo saben que "falló la persistencia".

5. **¿Cómo se prueba un error de persistencia sin tener una base de
   datos real caída?**
   Con un doble de prueba: `RepositorioSolicitudesQueFalla`
   implementa la misma interfaz que el repositorio real pero
   siempre lanza `ErrorPersistenciaException`. Se inyecta en el
   caso de uso en la prueba y se verifica que el exportador nunca se
   invoca.

6. **¿Por qué no se usó PHPUnit?**
   La consigna pide "ningún framework". Para que esa restricción
   aplique también a las pruebas, se construyó un runner mínimo
   (`tests/ejecutar_pruebas.php`) que descubre clases `*Test.php` y
   ejecuta sus métodos `prueba_*` con aserciones propias, sin
   depender de Composer ni de PHPUnit.

7. **¿Dónde está la configuración (rutas, credenciales)?**
   En `config/config.php`, que lee de variables de entorno o de un
   archivo `.env` (no versionado; `.env.example` sí se versiona como
   plantilla). Ninguna ruta ni credencial está escrita directamente
   en el código de Domain/Application/Persistence.

8. **Si me piden modificar un elemento en vivo, ¿qué podría hacer?**
   Ejemplos preparados:
   - Agregar un nuevo criterio de filtro (por ejemplo, folio exacto):
     agregar el campo a `CriteriosFiltro`, a `EntradaFiltroReporte`,
     y una condición más en
     `RepositorioSolicitudesAdministrativasPDO::construirCondiciones()`
     — sin tocar `Application`.
   - Cambiar el mensaje de error de `FormatoNoSoportadoException` y
     mostrar que solo se toca `Domain\FormatoExportacion`.

## Lo que NO debo decir en la defensa

- No decir que el proyecto "usa Composer" o "tiene autoload PSR-4
  estándar": el autoload es manual (`spl_autoload_register` en
  `bootstrap.php`), a propósito, para no depender de Composer.
- No decir que hay una capa "Infrastructure" separada: la actividad
  pidió exactamente cuatro capas, y aquí Persistence agrupa tanto el
  acceso a PDO como la escritura de archivos exportados.
