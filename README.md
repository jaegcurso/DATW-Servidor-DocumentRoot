# Ejercicio 001 - Mi catálogo de lenguajes (Arrays indexados)

Primera fase de la práctica de Desarrollo de Aplicaciones con Tecnologías Web (entorno servidor). En esta rama se construye un catálogo básico de lenguajes de programación utilizando PHP y Bootstrap 5.3.3 en local.

## Qué se implementa en esta rama

- **Arrays indexados en PHP:** listado simple de lenguajes de programación.
- **Conteo dinámico:** uso de `count()` para mostrar el total de elementos en el encabezado.
- **Generación de vista con `foreach` y Heredoc:** separación de la lógica PHP en la cabecera y el renderizado HTML mediante tarjetas de Bootstrap.
- **Enlaces de navegación:** acceso rápido al índice general en [`main`](https://github.com) o a la siguiente evolución en [`ejercicio-002`](https://github.com).

## Estructura en esta rama

```text
proyecto/
├── css/
│   └── bootstrap.min.css   # Bootstrap 5.3.3 en local
├── index.php               # Lógica PHP (array indexado) y vista HTML
└── README.md               # Documentación de esta rama
```

## Cómo probarlo en local

1. Cambiar a esta rama dentro del repositorio:
   ```bash
   git switch ejercicio-001
   ```
2. Abrir en el navegador `http://localhost/DATW-Servidor/p1/proyecto/`.
