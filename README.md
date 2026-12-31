# Acumulación del mantra de Gueshela

Contador colectivo y anónimo de recitaciones del mantra de Gueshela. Varias personas practican, cada una desde su celular, y suman sus recitaciones a un total común que avanza hacia una meta (por defecto, 100.000).

No hace falta crear una cuenta ni dar datos personales: se entra al enlace, se suman las recitaciones y listo.

## Qué hace

- **Total compartido**: muestra lo acumulado entre todos, con un anillo de progreso hacia la meta, cuánto se sumó hoy, cuántas personas participan y una estimación de en cuántos días se llegaría a la meta al ritmo actual.
- **Dos formas de sumar**:
  - *Ya las conté*: se escribe la cantidad, o se usan los atajos +7, +21 y +108.
  - *Contar ahora*: un botón grande funciona como mala. Cada toque cuenta una recitación, vibra al completar cada vuelta de 108 y, al terminar, el total se ofrece al contador común.
- **Ofrendas recientes**: lista las últimas 6. Al tocar la tarjeta se da vuelta y muestra el acumulado de los últimos 7 días.
- **Deshacer**: cada persona puede borrar lo que sumó desde su dispositivo durante los 30 minutos siguientes, por si se equivocó al tipear.
- **Se instala como app** (PWA) en el celular o la compu, y sin conexión muestra el último total conocido.
- **Pantalla de Ajustes**, protegida con clave, para cambiar la meta, activar la estadística personal, cerrar un ciclo (el contador vuelve a cero y lo acumulado queda en el historial) y ver los ciclos anteriores.

## Privacidad

- No se guardan nombres, IPs ni identificadores en claro: todo se guarda como huella (hash SHA-256) con una sal propia de cada instalación.
- La estadística personal viene apagada. Si se activa, cada persona puede elegir un nombre para ver su propio acumulado; ese nombre tampoco se guarda, solo su huella.
- Para evitar abusos hay un tope por ofrenda (50.000) y un límite de 20 ofrendas cada 10 minutos por dispositivo o IP.

## Tecnología

Es intencionalmente simple, sin frameworks ni paso de compilación, para que se pueda subir a cualquier hosting compartido:

- **Backend**: PHP 8.1 o superior, sin dependencias. `api.php` es una API JSON chica (consultar el estado, sumar, deshacer).
- **Base de datos**: SQLite, en un único archivo que se crea solo la primera vez.
- **Frontend**: HTML, CSS y JavaScript puro (`app.js`). La página se actualiza sola cada 20 segundos.
- **PWA**: `manifest.webmanifest` y un service worker (`sw.js`) para instalarla y para que funcione sin conexión.

## Estructura

| Archivo | Para qué sirve |
|---|---|
| `index.php` | La página principal |
| `app.js`, `estilos.css` | Comportamiento y estilos de la página |
| `api.php` | La API que lee y escribe las ofrendas |
| `db.php` | Conexión a SQLite y creación de las tablas |
| `config.php` | Textos (título, frase destacada, mantras y los textos que van antes, dedicatoria, dorso de la tarjeta) y parámetros (meta, límites, zona horaria) |
| `ajustes.php` | Pantalla de administración |
| `clave.php` | Define la clave de Ajustes desde la consola |
| `sw.js`, `manifest.webmanifest`, `iconos/` | Lo necesario para instalarla como app |
| `data/` | Donde vive la base SQLite (bloqueada desde la web) |

## Cómo ponerlo en marcha

1. Copiar los archivos a un servidor con PHP 8.1+ y la extensión `pdo_sqlite` (Apache, o Laragon/XAMPP en local).
2. Ajustar los textos y parámetros en `config.php`. En el servidor conviene crear un `config.local.php` (no se versiona) que pise solo lo necesario, por ejemplo para guardar la base fuera de la carpeta pública:

   ```php
   <?php
   return ['db' => '/home/usuario/datos/mantras.sqlite'];
   ```

3. Definir la clave de Ajustes por consola:

   ```bash
   echo 'una-clave-de-al-menos-8-caracteres' | php clave.php
   ```

4. Abrir el sitio en el navegador. La base se crea sola con la primera visita.
