# Ejercicio 002 - Historia de los lenguajes (Arrays asociativos)

Segunda fase de la práctica de Desarrollo de Aplicaciones con Tecnologías Web (entorno servidor). Evolución del catálogo inicial incorporando el año de creación de cada lenguaje y su antigüedad calculada dinámicamente.

## Qué se implementa en esta rama

- **Arrays asociativos (`clave => valor`):** asociación de cada lenguaje con su año de lanzamiento.
- **Cálculo dinámico de fechas:** uso de `date("Y")` para calcular los años transcurridos desde la creación de cada lenguaje sin valores fijos en el código.
- **Tarjetas adaptadas:** visualización del nombre, año de origen y antigüedad en cada tarjeta de Bootstrap 5.3.3.
- **Enlaces de navegación:** volver a [`ejercicio-001`](https://github.com), ir al índice en [`main`](https://github.com) o avanzar a [`ejercicio-003`](https://github.com).

## Estructura en esta rama

```text
proyecto/
├── css/
│   └── bootstrap.min.css   # Bootstrap 5.3.3 en local
├── index.php               # Lógica PHP (array asociativo y cálculo de años) y vista HTML
└── README.md               # Documentación de esta rama
```

## Cómo probarlo en local

1. Cambiar a esta rama dentro del repositorio:
   ```bash
   git switch ejercicio-002
   ```
2. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.
