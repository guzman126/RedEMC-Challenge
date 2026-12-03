# Uso de IA en RedEMC-Challenge

Borrador en desarrollo.

## Herramientas utilizadas

Utilicé ChatGPT para analizar los requerimientos, delimitar el alcance del desafío, discutir la arquitectura y definir la estructura inicial del proyecto.

Utilicé Codex para inicializar la estructura del proyecto, configurar el repositorio, diagnosticar el entorno local y configurar Docker y Docker Compose.

Las restricciones de permisos impidieron que Codex iniciara los contenedores desde su entorno. Ejecuté los comandos manualmente y verifiqué el funcionamiento de Apache, las extensiones PHP, la protección de las rutas privadas y la conexión PDO a MySQL.

ChatGPT me asistió en el diseño de la tabla `persons`, sus tipos de datos, índices y restricciones. Escribí y ejecuté manualmente `schema.sql`. Probé las restricciones de unicidad, los múltiples valores `NULL`, la fecha automática y el ordenamiento de los registros. Finalmente, ejecuté un rollback para no conservar los datos de prueba.

Utilicé Codex como apoyo para el maquetado inicial del frontend.

## Propuesta revisada

ChatGPT propuso inicialmente una arquitectura con Services y Repositories independientes. Cuestioné esa propuesta y elegí un MVC ligero porque me pareció más proporcional al alcance del desafío y ya tenía experiencia trabajando con MVC.

## Prompts clave

Pendiente de seleccionar dos o tres prompts reales del desarrollo.

## Aprendizajes

Pendiente de completar a partir de la experiencia durante la prueba.
