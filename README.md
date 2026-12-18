# Desarrollo de Aplicaciones con Tecnologías Web (Entorno Servidor)

Repositorio de prácticas del bloque de arrays y manejo de ficheros en PHP. Cada ejercicio se desarrolla de forma independiente en su propia rama (`ejercicio-XXX`), manteniendo este `README.md` sincronizado entre la rama `main` y el último ejercicio activo.

---

## Índice de ejercicios (Ramas)

- [`main`](../../tree/main) — Rama base del proyecto y documentación general.
- [`ejercicio-001`](../../tree/ejercicio-001) — **Mi catálogo de lenguajes:** recorrido con `foreach` sobre un array indexado de 6 lenguajes generando tarjetas Bootstrap dinámicas.
- [`ejercicio-002`](../../tree/ejercicio-002) — **Historia de los lenguajes de programación:** array asociativo (`lenguaje => año`) con cálculo dinámico de años transcurridos mediante `(int) date("Y")`.
- [`ejercicio-003`](../../tree/ejercicio-003) — **Catálogo multidimensional:** array multidimensional asociativo (`year`, `descripcion`, `imagen`, `web`) con logotipos SVG locales, enlace a webs oficiales y gestión de Bootstrap vía `npm`.
- [`ejercicio-004`](../../tree/ejercicio-004) — **Explorador de ficheros:** lectura dinámica del `DocumentRoot` con `scandir()`, filtrado de `.` y `..`, y clasificación entre directorios (amarillo) y ficheros (azul).
- [`ejercicio-005`](../../tree/ejercicio-005) — **Identificador y lanzador de aplicaciones PHP *(Último ejercicio)*:** clasificación con `switch (true)`, `is_file()` y `pathinfo()` entre directorios normales, aplicaciones PHP (con `index.php`) y ficheros `.php`, con ejecución directa en nueva pestaña.

---

## Último ejercicio implementado: `ejercicio-005` — Explorador de aplicaciones PHP

Quinta fase de la práctica. En esta rama se amplía el explorador de archivos del servidor para identificar aplicaciones y ficheros PHP, permitiendo ejecutarlos directamente en una nueva pestaña del navegador.

### Qué se implementa en esta rama

- **Clasificación con `switch (true)`:** distinción automática entre directorios normales (tarjeta amarilla `warning`), aplicaciones PHP que contienen `index.php` (tarjeta verde `success`) y ficheros con extensión `.php` (tarjeta azul `primary`).
- **Análisis de rutas y existencia:** uso de `is_dir()`, `is_file()` y `pathinfo()` para filtrar el contenido de `$_SERVER['DOCUMENT_ROOT']`, omitiendo elementos ocultos (`.`, `..`) y ficheros que no tengan extensión `.php`.
- **Ejecución directa y URLs seguras:** generación dinámica de botones de ejecución con `target="_blank"` y codificación de nombres con `rawurlencode()`.
- **Contadores dinámicos e iconos locales:** recuento en tiempo real de directorios, aplicaciones PHP y ficheros PHP, utilizando **Bootstrap 5.3.9** vía `npm` y el logotipo local `img/php.svg`.

### Estructura del proyecto

```text
proyecto/
├── img/
│   ├── c.svg
│   ├── java.svg
│   ├── javascript.svg
│   ├── kotlin.svg
│   ├── php.svg             # Logotipo SVG utilizado en las tarjetas de ficheros PHP
│   └── python.svg
├── node_modules/           # Dependencias instaladas con npm (ignoradas en Git)
├── .gitignore              # Exclusión de node_modules/
├── index.php               # Lógica PHP (scandir, switch, pathinfo) y vista HTML
├── package.json            # Dependencias del proyecto (Bootstrap 5.3.9)
├── package-lock.json       # Versiones exactas de las dependencias
└── README.md               # Documentación general y del último ejercicio
```

### Cómo probarlo en local

1. Cambiar a la rama del ejercicio e instalar las dependencias locales:
   ```bash
   git switch ejercicio-005
   npm install
   ```
2. Asegurarse de tener activo el servidor web Apache en Ubuntu:
   ```bash
   sudo systemctl start apache2
   ```
3. Abrir en el navegador:
   ```text
   http://localhost/DATW-Servidor/p1/proyecto/
   ```
