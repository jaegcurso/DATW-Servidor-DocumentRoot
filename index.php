<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$root = $_SERVER['DOCUMENT_ROOT'];
$dirCounter = 0;
$filesCounter = 0;
$html = "";

$files = scandir($root);

foreach ($files as $file) {
    if ($file[0] == ".") {
        continue;
    }

    if (is_dir("$root/$file")) {
        $dirCounter++;
        $icon = "📁";
        $color = "warning";
        $type = "Directorio";
    } else {
        $filesCounter++;
        $icon = "📄";
        $color = "primary";
        $type = "Archivo";
    }

    $html .= <<<HTML
    <div class="col-md-4">
        <div class="card h-100 border-$color">
            <div class="card-body text-center">
                <div class="display-4">$icon</div>
                <h5 class="card-title mt-2">$file</h5>
                <p class="card-text text-secondary">$type</p>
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explorador de ficheros</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1>Explorador de ficheros</h1>
    <p class="text-muted">Directorio: <?= $root ?></p>
    <div class="row g-3">
        <div class="col-6">
            <div class="card border-warning text-center">
                <div class="card-body">
                    <h2><?= $dirCounter ?></h2>
                    <p class="mb-0 text-secondary">Directorios</p>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-primary text-center">
                <div class="card-body">
                    <h2><?= $filesCounter ?></h2>
                    <p class="mb-0 text-secondary">Archivos</p>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row g-3 mb-5">
        <?= $html ?>
    </div>
</div>
</body>
</html>
