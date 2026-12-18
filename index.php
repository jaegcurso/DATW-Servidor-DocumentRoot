<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$root = $_SERVER['DOCUMENT_ROOT'];
$dirCounter = 0;
$appCounter = 0;
$phpFilesCounter = 0;
$html = "";

$files = scandir($root);

foreach ($files as $file) {
    if ($file[0] == ".") {
        continue;
    }

    $fullPath = "$root/$file";
    $urlEncoded = rawurlencode($file);
    $button = "";

    switch (true) {
        case is_dir($fullPath) && is_file("$fullPath/index.php"):
            $appCounter++;
            $icon = "🖥️";
            $color = "success";
            $type = "Aplicación PHP";
            $button = "<a href='/$urlEncoded/' target='_blank' class='btn btn-success btn-sm mt-2'>Ejecutar</a>";
            break;

        case is_dir($fullPath):
            $dirCounter++;
            $icon = "📁";
            $color = "warning";
            $type = "Directorio";
            break;

        case strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) === "php":
            $phpFilesCounter++;
            $icon = "<img src='img/php.svg' alt='PHP' style='height: 3.5rem;'>";
            $color = "primary";
            $type = "Fichero PHP";
            $button = "<a href='/$urlEncoded' target='_blank' class='btn btn-primary btn-sm mt-2'>Ejecutar</a>";
            break;

        default:
            continue 2;
    }

    $html .= <<<HTML
    <div class="col-md-4">
        <div class="card h-100 border-$color">
            <div class="card-body text-center d-flex flex-column justify-content-between">
                <div>
                    <div class="display-4">$icon</div>
                    <h5 class="card-title mt-2">$file</h5>
                    <p class="card-text text-secondary mb-1">$type</p>
                </div>
                <div>
                    $button
                </div>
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
    <title>Explorador de aplicaciones PHP</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1>Explorador de aplicaciones PHP</h1>
    <p class="text-muted">Directorio: <?= $root ?></p>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-warning text-center">
                <div class="card-body">
                    <h2><?= $dirCounter ?></h2>
                    <p class="mb-0 text-secondary">Directorios</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success text-center">
                <div class="card-body">
                    <h2><?= $appCounter ?></h2>
                    <p class="mb-0 text-secondary">Aplicaciones PHP</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-primary text-center">
                <div class="card-body">
                    <h2><?= $phpFilesCounter ?></h2>
                    <p class="mb-0 text-secondary">Ficheros PHP</p>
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
