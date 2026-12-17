<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$languages = [
        "PHP" => [
                "year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => '<i class="fa-brands fa-php"></i>',
                "web" => "https://www.php.net"
        ],
        "Java" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => '<i class="fa-brands fa-java"></i>',
                "web" => "https://java.com"
        ],
        "Python" => [
                "year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => '<i class="fa-brands fa-python"></i>',
                "web" => "https://python.org"
        ],
        "JavaScript" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => '<i class="fa-brands fa-js"></i>',
                "web" => "https://mozilla.org"
        ],
        "C" => [
                "year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => '<i class="fa-solid fa-code"></i>',
                "web" => "https://open-std.org"
        ],
        "Kotlin" => [
                "year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => '<i class="fa-solid fa-mobile-screen"></i>',
                "web" => "https://kotlinlang.org"
        ],
        "Rust" => [
                "year" => 2010,
                "descripcion" => "Programación de sistemas segura y concurrente",
                "imagen" => '<i class="fa-brands fa-rust"></i>',
                "web" => "https://rust-lang.org"
        ]
];

$totalLanguages = count($languages);
$htmlCards = "";

foreach ($languages as $title => $info) {
    $htmlCards .= <<<HTML
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-img-top bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fs-1" style="height: 140px;">
                {$info['imagen']}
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
    <link rel="stylesheet" href="node_modules/@fortawesome/fontawesome-free/css/all.min.css">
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
