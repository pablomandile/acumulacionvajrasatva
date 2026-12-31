<?php
// Ajustes del contador. Cambiá estos valores y recargá la página.
// Si existe config.local.php (no se versiona), sus valores pisan a estos: sirve
// para que en el servidor la base viva fuera de la carpeta pública.
$config = [
    'titulo'   => 'Acumulación de Vajrasatva',
    // Resumen que muestran WhatsApp, Telegram y los buscadores al compartir el enlace.
    'descripcion' => 'Tablero colectivo para sumar las recitaciones del mantra de Vajrasatva.',
    // Frase destacada que va entre el título y el mantra. Dejala vacía ('') para no mostrarla.
    'destacado' => 'La Sangha de Córdoba te agradece, Gueshela, estos 50 años de bondad, haciéndote una ofrenda llena de amor de 100.000 mantras ❤️',

    // Imagen entre la frase destacada y el recuadro del mantra. Vacía ('') no se muestra.
    'imagen'     => 'imagenes/gueshela.jpg',
    'imagen_alt' => 'Gueshe Kelsang Gyatso Rimpoche sonriendo frente a un micrófono, con la cita: «Desarrollar compasión y sabiduría y ayudar a los demás cuando sea posible, es el verdadero significado de la vida».',

    // Frase destacada entre la imagen y «¿Qué haremos?». Vacía ('') no se muestra.
    'frase_antes_del_plan' => '«Así pues, el logro de la iluminación es muy sencillo. Lo único que debemos hacer es esforzarnos en purificar la mente.»',

    // Mantras que se muestran en el recuadro, en este orden: 'etiqueta' => 'texto'.
    // Todas las recitaciones suman al mismo total, sin distinguir de qué mantra son.
    'mantras' => [
        'Mantra largo' => 'OM VAJRA SATTO SAMAYA, MANU PALAYA, VAJRA SATTO, TENO PATITA, DRIDHO ME BHAUA, SUTO KAYO MEBHAUA, SUPO KAYO ME BHAUA, ANURAKTO ME BHAUA, SARVA SIDDHI ME PRAYATZSA, SARVA KARMA SUTZSA ME, TZSITAM SHRIYAM KURU HUM, HA HA HA HA HO, BHAGAVEN, SARVA TATHAGATA, VAJRA MA ME MUNTSA, VAJRA BHAUA, MAHA SAMAYA SATTO AH HUM PHET',
        'Mantra corto' => 'OM VAJRA SATTO SARVA SIDDHI HUM',
    ],

    // Textos del recuadro antes de los mantras, en este orden. Cualquiera vacío ('') no se muestra.
    // Introducción: letra normal.
    'introduccion' => 'Para que esta práctica de purificación sea eficaz debemos aplicar los cuatro poderes oponentes de manera correcta. '
                    . 'El poder de la destrucción consiste en arrepentirnos de las acciones perjudiciales que hemos cometido en el pasado; '
                    . 'el poder de la promesa, en tomar la determinación de no repetir estas acciones; '
                    . 'el poder de la dependencia, en refugiarnos en Guru Vajrasatva, '
                    . 'y el poder de la fuerza oponente, en recitar el mantra.',
    // Frase que presenta la súplica: letra chica.
    'antes_de_la_suplica' => 'Suplicamos mentalmente a Vajrasatva del siguiente modo:',
    // Súplica: en itálica. Cada salto de línea se respeta.
    'suplica' => 'Por favor, protégenos a mí y a todos los seres sintientes de los peligros de las acciones perjudiciales y sus efectos.',

    'dedicatoria' => 'Que por nuestra acumulación de méritos todos los seres alcancen la felicidad y sus causas, y se liberen del sufrimiento y de sus causas.',

    // Dorso de la tarjeta del total: se ve al tocarla (no hay ningún botón que lo anuncie).
    // Un elemento por párrafo.
    'cita' => [
        'Sin paz interior, la paz externa es imposible.',
    ],
    // Si es una cita textual, obra y autor se muestran debajo. Vacíos ('') no se muestran.
    'cita_obra'  => '',
    'cita_autor' => '',

    // Meta de la acumulación (se muestra el anillo de progreso hacia este número).
    'meta' => 100000,

    // Máximo que se puede sumar de una sola vez (evita errores de tipeo como 1080000).
    'max_por_ofrenda' => 50000,

    // Durante cuántos minutos alguien puede deshacer lo que sumó desde su dispositivo.
    'minutos_para_deshacer' => 30,

    // Cuántas ofrendas puede hacer un mismo dispositivo/IP cada 10 minutos.
    'limite_cada_10_min' => 20,

    'zona_horaria' => 'America/Argentina/Buenos_Aires',

    // Dónde se guarda la base SQLite. La carpeta data/ está bloqueada con .htaccess.
    'db' => __DIR__ . '/data/mantras.sqlite',
];

$local = __DIR__ . '/config.local.php';
return is_file($local) ? array_replace($config, require $local) : $config;
