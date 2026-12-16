# DATW-Servidor - Ejercicios de Arrays y Explorador de DocumentRoot

Esta es una práctica de Desarrollo de Aplicaciones con Tecnologías Web (módulo de entorno servidor) organizada por ramas en Git (usando SHA-256) para resolver los ejercicios de arrays en PHP y construir de forma progresiva un acceso gráfico a mi ***DocumentRoot***.

## Estado actual del proyecto

De momento he completado las dos primeras ramas evolutivas usando Bootstrap 5.3.3 en local y separando la lógica PHP (con Heredoc y variables en inglés) de la vista HTML:

- **`ejercicio-001` (Mi catálogo de lenguajes):** manejo de arrays indexados, conteo de elementos con `count()` y generación dinámica de tarjetas mediante `foreach`.
- **`ejercicio-002` (Historia de los lenguajes):** evolución a arrays asociativos (`clave => valor`), cálculo dinámico de antigüedad con `date("Y")` y tarjetas adaptadas.

## Estructura actual

```text
proyecto/
├── css/
│   └── bootstrap.min.css   # Bootstrap 5.3.3 en local
├── index.php               # Lógica PHP y vista HTML del ejercicio de la rama activa
└── README.md               # Este archivo
```

## Cómo probarlo en local

1. Clonar el repositorio dentro de `/var/www/html/` (o en la carpeta pública de tu servidor local con PHP):
   ```bash
   git clone git@github.com:jaegcurso/DATW-Servidor-DocumentRoot.git
   ```
2. Cambiar a la rama del ejercicio que quieras revisar:
   ```bash
   git switch ejercicio-001   # o ejercicio-002
   ```
3. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.
