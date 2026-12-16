<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Declaro un array con los 6 lenguajes iniciales
$lenguajes = [
    "PHP",
    "JavaScript",
    "Python",
    "Java",
    "C",
    "Kotlin"
];

// 3. Obtengo el total de lenguajes del catálogo
$totalLenguajes = count($lenguajes);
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

    <!-- Muestro cuántos lenguajes contiene el catálogo -->
    <p class="lead">Total de lenguajes en el catálogo: <strong><?= $totalLenguajes ?></strong></p>

    <section class="box">
        <!-- Contenedor fila de Bootstrap con separación g-3 -->
        <div class="row g-3">
            <?php foreach ($lenguajes as $lenguaje): ?>
                <div class="col-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary">&lt;/&gt;</div>
                            <h3 class="card-title mt-2"><?= htmlspecialchars($lenguaje) ?></h3>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
</body>
</html>
