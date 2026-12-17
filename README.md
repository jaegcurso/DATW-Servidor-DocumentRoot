# DATW-Servidor - Ejercicios de Arrays y Explorador de DocumentRoot

Esta es una práctica de Desarrollo de Aplicaciones con Tecnologías Web (módulo de entorno servidor) organizada por ramas en Git (usando SHA-256) para resolver los ejercicios de arrays en PHP y construir de forma progresiva un acceso gráfico a mi ***DocumentRoot***.

## Estado actual del proyecto

De momento he completado las tres primeras ramas evolutivas separando la lógica PHP (con Heredoc y variables en inglés) de la vista HTML (haz clic en cada rama para ver su código directamente en GitHub):

- **[`ejercicio-001`](https://github.com/jaegcurso/DATW-Servidor-DocumentRoot/tree/ejercicio-001) (Mi catálogo de lenguajes):** manejo de arrays indexados, conteo de elementos con `count()` y generación dinámica de tarjetas mediante `foreach`.
- **[`ejercicio-002`](https://github.com/jaegcurso/DATW-Servidor-DocumentRoot/tree/ejercicio-002) (Historia de los lenguajes):** evolución a arrays asociativos (`clave => valor`), cálculo dinámico de antigüedad con `date("Y")` y tarjetas adaptadas.
- **[`ejercicio-003`](https://github.com/jaegcurso/DATW-Servidor-DocumentRoot/tree/ejercicio-003) (Catálogo multidimensional con logos SVG y enlaces):** uso de arrays multidimensionales asociativos (`nombre => [datos]`), integración de Bootstrap 5.3.8 en local mediante `npm`, y tarjetas con los logos SVG oficiales de cada lenguaje y enlaces a su web.

## Estructura actual

```text
proyecto/
├── img/                    # Logos SVG de los lenguajes de programación
├── node_modules/           # Dependencias instaladas con npm (ignoradas en Git)
├── .gitignore              # Exclusión de node_modules/
├── index.php               # Lógica PHP y vista HTML del ejercicio de la rama activa
├── package.json            # Dependencias del proyecto (Bootstrap 5.3.8)
├── package-lock.json       # Versiones exactas de las dependencias
└── README.md               # Este archivo
```

## Cómo probarlo en local

1. Clonar el repositorio dentro de `/var/www/html/` (o en la carpeta pública de tu servidor local con PHP):
   ```bash
   git clone git@github.com:jaegcurso/DATW-Servidor-DocumentRoot.git
   ```
2. Entrar en la carpeta `proyecto`, cambiar a la rama del ejercicio que quieras revisar e instalar las dependencias en local (necesario a partir de `ejercicio-003`):
   ```bash
   cd DATW-Servidor/p1/proyecto
   git switch ejercicio-003   # o ejercicio-001, ejercicio-002
   npm install
   ```
3. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.
