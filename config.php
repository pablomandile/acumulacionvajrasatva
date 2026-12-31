<?php
// Ajustes del contador. Cambiá estos valores y recargá la página.
// Si existe config.local.php (no se versiona), sus valores pisan a estos: sirve
// para que en el servidor la base viva fuera de la carpeta pública.
$config = [
    'titulo'   => 'Acumulación del mantra de Vajrasatva',
    // Frase destacada que va entre el título y el mantra. Dejala vacía ('') para no mostrarla.
    'destacado' => 'La Sangha de Córdoba te agradece, Gueshela, estos 50 años de bondad, haciéndote una ofrenda llena de amor de 100.000 mantras ❤️',

    // Imagen entre la frase destacada y el recuadro del mantra. Vacía ('') no se muestra.
    'imagen'     => 'imagenes/vajrasatva.jpg',
    'imagen_alt' => 'Buda Vajrasatva sentado sobre un loto, sosteniendo un vajra a la altura del corazón y una campana en la cadera, frente a un aura dorada en un paisaje con agua y montañas.',

    // Mantras que se muestran en el recuadro, en este orden: 'etiqueta' => 'texto'.
    // Todas las recitaciones suman al mismo total, sin distinguir de qué mantra son.
    'mantras' => [
        'Mantra largo' => 'OM VAJRA SATTO SAMAYA, MANU PALAYA, VAJRA SATTO, TENO PATITA, DRIDHO ME BHAUA, SUTO KAYO MEBHAUA, SUPO KAYO ME BHAUA, ANURAKTO ME BHAUA, SARVA SIDDHI ME PRAYATZSA, SARVA KARMA SUTZSA ME, TZSITAM SHRIYAM KURU HUM, HA HA HA HA HO, BHAGAVEN, SARVA TATHAGATA, VAJRA MA ME MUNTSA, VAJRA BHAUA, MAHA SAMAYA SATTO AH HUM PHET',
        'Mantra corto' => 'OM VAJRA SATTO SARVA SIDDHI HUM',
    ],

    // Significado del mantra: se muestra arriba del mantra, más chico. Cada salto de línea se respeta.
    // Dejalo vacío ('') para no mostrarlo.
    'significado' => "¡Oh, Guru Vajradhara, Kalpabhadra\n"
                   . "Samudra Shribhadra, Kelsang Gyatso Gloria Excelente!\n"
                   . "Sarva Sidhi Hum, por favor,\n"
                   . "concédeme todos los logros, en particular el estado de la Unión de Heruka.",

    // Frase de transición entre el significado y el mantra. Vacía ('') no se muestra.
    'antes_del_mantra' => 'Nos concentramos en el significado de esta súplica y recitamos con fe el siguiente mantra tantas veces como deseemos.',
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
