<?php
echo "<h2>Diagnostico de archivos</h2>";
echo "<p><b>Ruta actual:</b> " . __DIR__ . "</p>";
echo "<p><b>URL base:</b> http://localhost/biblioteca-digital/</p><hr>";

$archivos = [
    'index.php',
    'config.php',
    'style.css',
    'nav.php',
    'logout.php',
    'seeders.php',
    'generos/listar.php',
    'generos/crear.php',
    'generos/editar.php',
    'generos/eliminar.php',
    'uploads/portadas/',
];

foreach ($archivos as $f) {
    $existe = file_exists(__DIR__ . '/' . $f) ? '✅ EXISTE' : '❌ NO EXISTE';
    echo "<p>$existe — <code>$f</code></p>";
}

echo "<hr><p><b>URL para probar generos:</b></p>";
echo "<p><a href='http://localhost/biblioteca-digital/generos/listar.php'>http://localhost/biblioteca-digital/generos/listar.php</a></p>";
?>