# Uso de IA en RedEMC-Challenge

Borrador en desarrollo.

## Herramientas utilizadas

Utilicé ChatGPT para analizar los requerimientos, delimitar el alcance del desafío, discutir la arquitectura y definir la estructura inicial del proyecto.

Utilicé Codex para inicializar la estructura del proyecto, configurar el repositorio, diagnosticar el entorno local y configurar Docker y Docker Compose.

Las restricciones de permisos impidieron que Codex iniciara los contenedores desde su entorno. Ejecuté los comandos manualmente y verifiqué el funcionamiento de Apache, las extensiones PHP, la protección de las rutas privadas y la conexión PDO a MySQL.

ChatGPT me asistió en el diseño de la tabla `persons`, sus tipos de datos, índices y restricciones. Escribí y ejecuté manualmente `schema.sql`. Probé las restricciones de unicidad, los múltiples valores `NULL`, la fecha automática y el ordenamiento de los registros. Finalmente, ejecuté un rollback para no conservar los datos de prueba.

Utilicé Codex como apoyo para el maquetado inicial del frontend. Incorporé el logo de RedEMC y realicé mis propios ajustes visuales.

ChatGPT me asistió en el diseño y la generación del código de `Database.php`, `Person.php`, `PersonValidator.php`, `PersonController.php` y `public/api/persons.php`. Incorporé el código manualmente y verifiqué cada componente desde la terminal. Las pruebas de integración utilizaron transacciones y rollback para evitar conservar registros temporales. Verifiqué el endpoint con curl y obtuve las respuestas HTTP 200, 201, 400, 405, 409, 415 y 422.

Discutí con ChatGPT las diferencias entre el enrutamiento de Yii2 y el punto de entrada HTTP en PHP nativo. ChatGPT también me asistió en la implementación de `validation.js`. Probé personalmente 11 casos desde la consola del navegador.

ChatGPT me asistió en el diseño de la integración Ajax y utilicé Codex para implementarla. Verifiqué personalmente desde un navegador real los 14 casos de prueba de integración del formulario de P07. Todos funcionaron correctamente.

ChatGPT me asistió en la definición del comportamiento y la estrategia de paginación. Utilicé Codex para implementar los controles en el frontend reutilizando la paginación del backend.

## Propuesta revisada

ChatGPT propuso inicialmente una arquitectura con Services y Repositories independientes. Cuestioné esa propuesta y elegí un MVC ligero porque me pareció más proporcional al alcance del desafío y ya tenía experiencia trabajando con MVC.

## Prompts clave

El pedido de P07 para conectar el formulario y el listado con jQuery y Ajax es candidato. La selección definitiva de prompts queda pendiente.

## Aprendizajes

Pendiente de completar a partir de la experiencia durante la prueba.
