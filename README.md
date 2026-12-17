# Ejercicio 003 - Catálogo multidimensional con logos SVG y enlaces

Tercera fase de la práctica de Desarrollo de Aplicaciones con Tecnologías Web (entorno servidor). En esta rama se reestructura el proyecto con gestión de dependencias mediante `npm`, logos vectoriales locales y una estructura de datos multidimensional.

## Qué se implementa en esta rama

- **Arrays multidimensionales asociativos:** estructura `nombre => [year, descripcion, imagen, web]` para almacenar toda la ficha técnica de cada lenguaje.
- **Gestión de dependencias con `npm`:** instalación local de Bootstrap 5.3.8 (`package.json`) ignorando `node_modules/` en Git mediante `.gitignore`.
- **Logos SVG locales:** integración de los logotipos vectoriales oficiales (`img/*.svg`) en tarjetas de estilo claro con enlace externo seguro (`rel="noopener noreferrer"`) a cada web oficial.
- **Enlaces de navegación:** revisar [`ejercicio-001`](https://github.com), [`ejercicio-002`](https://github.com) o volver al índice general en [`main`](https://github.com).

## Estructura en esta rama

```text
proyecto/
├── img/                    # Logos SVG de los lenguajes de programación
├── node_modules/           # Dependencias instaladas con npm (ignoradas en Git)
├── .gitignore              # Exclusión de node_modules/
├── index.php               # Lógica PHP (array multidimensional) y vista HTML
├── package.json            # Dependencias del proyecto (Bootstrap 5.3.8)
├── package-lock.json       # Versiones exactas de las dependencias
└── README.md               # Documentación de esta rama
```

## Cómo probarlo en local

1. Cambiar a esta rama e instalar las dependencias locales:
   ```bash
   git switch ejercicio-003
   npm install
   ```
2. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.
