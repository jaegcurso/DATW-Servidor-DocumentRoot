<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Array asociativo con el nombre del lenguaje y su año de aparición
$lenguajes = [
    "PHP" => 1995,
    "Java" => 1995,
    "Python" => 1991,
    "JavaScript" => 1995,
    "C" => 1972,
    "Kotlin" => 2011
];

// 2. Añado un nuevo lenguaje al catálogo
$lenguajes["TypeScript"] = 2012;

// 3. Obtengo el año actual y el total de lenguajes
$anioActual = (int)date("Y");
$totalLenguajes = count($lenguajes);

// 4. Construyo las tarjetas recorriendo clave => valor con Heredoc
$tarjetas = "";
foreach ($lenguajes as $nombre => $anio) {
    $nombreSeguro = htmlspecialchars($nombre);
    $aniosTranscurridos = $anioActual - $anio;

    $tarjetas .= <<<HTML
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="display-6 text-primary">&lt;/&gt;</div>
                    <h3 class="card-title mt-2">$nombreSeguro</h3>
                    <p class="card-text mb-1">Año de aparición: <strong>$anio</strong></p>
                    <p class="card-text text-muted">Antigüedad: <strong>$aniosTranscurridos años</strong></p>
                </div>
            </div>
        </div>
    HTML;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Historia de los lenguajes</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light py-4">
<div class="container">
    <h1 class="mb-3">Historia de los lenguajes de programación</h1>

    <p class="lead">Total de lenguajes en el catálogo: <strong><?= $totalLenguajes ?></strong></p>

    <section class="box">
        <div class="row g-3">
            <?= $tarjetas ?>
        </div>
    </section>
</div>
</body>
</html>
