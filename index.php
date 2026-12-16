<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Declaro un array con los 6 lenguajes iniciales
$languages = [
    "PHP",
    "JavaScript",
    "Python",
    "Java",
    "C",
    "Kotlin"
];

// 2. Añado dos nuevos lenguajes al array
$languages[] = "TypeScript";
$languages[] = "Rust";

// 3. Obtengo el total de lenguajes del catálogo
$totalLanguages = count($languages);

// 4. Construyo las tarjetas recorriendo el array con Heredoc
$cards = "";
foreach ($languages as $language) {
    $secureName = htmlspecialchars($language);
    $cards .= <<<HTML
        <div class="col-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <div class="display-6 text-primary">&lt;/&gt;</div>
                    <h3 class="card-title mt-2">$secureName</h3>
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
    <title>Ejercicio 1 - Catálogo de lenguajes</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light py-4">
<div class="container">
    <h1 class="mb-3">Mi catálogo de lenguajes</h1>

    <p class="lead">Total de lenguajes en el catálogo: <strong><?= $totalLanguages ?></strong></p>

    <section class="box">
        <div class="row g-3">
            <?= $cards ?>
        </div>
    </section>
</div>
</body>
</html>
