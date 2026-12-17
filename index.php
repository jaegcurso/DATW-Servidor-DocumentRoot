<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$languages = [
        "PHP" => [
                "year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => "img/php.svg",
                "web" => "https://php.net"
        ],
        "Java" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => "img/java.svg",
                "web" => "https://java.com"
        ],
        "Python" => [
                "year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => "img/python.svg",
                "web" => "https://python.org"
        ],
        "JavaScript" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => "img/javascript.svg",
                "web" => "https://mozilla.org"
        ],
        "C" => [
                "year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => "img/c.svg",
                "web" => "https://open-std.org"
        ],
        "Kotlin" => [
                "year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => "img/kotlin.svg",
                "web" => "https://kotlinlang.org"
        ]
];

$totalLanguages = count($languages);
$htmlCards = "";

foreach ($languages as $title => $info) {
    $htmlCards .= <<<HTML
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-img-top bg-light border-bottom d-flex align-items-center justify-content-center p-3" style="height: 140px;">
                <img src="{$info['imagen']}" alt="Logo de $title" style="height: 80px; width: auto;">
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">$title <span class="badge bg-light text-dark border">{$info['year']}</span></h5>
                <p class="card-text text-muted">{$info['descripcion']}</p>
                <a href="{$info['web']}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary mt-auto">Ir al sitio oficial</a>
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
    <title>Catálogo</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-5">
    <h1 class="mb-4">Catálogo (<?= $totalLanguages ?> lenguajes)</h1>
    <div class="row">
        <?= $htmlCards ?>
    </div>
</main>
<script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
