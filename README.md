# DATW-Servidor - Explorador de mi DocumentRoot

Esta es una práctica de Desarrollo de Aplicaciones con Tecnologías Web (módulo de entorno servidor) para acceder de forma gráfica a los ejercicios y proyectos alojados en mi ***DocumentRoot***.

## Estado actual del proyecto

De momento tengo preparada la estructura base del proyecto en local con Bootstrap 5.3.3 y la primera prueba de generación dinámica de tarjetas en PHP utilizando bucles `foreach` y arrays.

## Estructura actual

```text
proyecto/
├── css/
│   └── bootstrap.min.css   # Bootstrap 5.3.3 en local
├── index.php               # Archivo principal
└── README.md               # Este archivo
```

## Cómo probarlo en local

1. Clonar el repositorio dentro de `/var/www/html/` (o en la carpeta pública de tu servidor local con PHP):
   ```bash
   git clone git@github.com:jaegcurso/DATW-Servidor-DocumentRoot.git
   ```
2. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.