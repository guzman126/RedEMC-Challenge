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

Verifiqué satisfactoriamente los 12 casos de prueba de paginación. Durante las pruebas manuales detecté un salto visual al cambiar de página. Le pedí a Codex que mantuviera visibles los registros anteriores hasta recibir la nueva respuesta Ajax y verifiqué la corrección.

Codex realizó una auditoría integral previa al despliegue y detectó seis hallazgos. Los revisé con asistencia de ChatGPT y decidí corregir cuatro: la instalación desde cero, los nombres Unicode, la disponibilidad de JavaScript y el truncamiento de datos en el formulario. Postergué dos mejoras opcionales de experiencia de usuario para evitar ampliar el alcance del desafío. Utilicé Codex para implementar las cuatro correcciones seleccionadas.

Verifiqué satisfactoriamente las pruebas de longitud, nombres con tildes y ñ, envío mediante Enter, protección con JavaScript deshabilitado y los 13 casos de regresión posteriores a las correcciones de la auditoría.

Durante las pruebas manuales en Safari vi los indicadores de los campos inválidos, pero algunos mensajes permanecían ocultos. Con asistencia de ChatGPT inspeccioné el contenido de los elementos y sus propiedades CSS en las herramientas de desarrollador. Los mensajes tenían el texto correcto y algunos tenían `display: none`. Desde la consola de Safari les agregué la clase `d-block` y confirmé que se mostraban. Utilicé Codex para incorporar la corrección de forma permanente.

## Cierre de P09 y P10

Probé el formulario en Chrome y Safari con la corrección de `d-block` incorporada. En ambos navegadores los mensajes de validación se mostraron correctamente. También verifiqué la adaptación de la interfaz a distintos anchos de pantalla y la navegación mediante teclado. Firefox quedó sin probar porque no lo tenía instalado.

Para verificar la instalación desde cero, construí y ejecuté una instancia Docker independiente con un proyecto Compose temporal. Otro proyecto local ocupaba el puerto 8081, así que usé el 8095 para la instancia temporal. Con `docker inspect` confirmé que la lista de montajes del contenedor web era `[]` y que la imagen funcionaba sin bind mounts.

Inicialicé una base nueva de MySQL 8.4 aplicando `database/schema.sql` con el usuario de aplicación. El endpoint respondió HTTP 200 con JSON válido, cero registros y un tamaño de página de 8. Registré una persona desde el navegador y comprobé que seguía en el listado después de refrescar la página. Al terminar, eliminé los contenedores, el volumen y la red del proyecto temporal y verifiqué que el entorno original seguía intacto.

Completé satisfactoriamente las 13 verificaciones finales previstas para P09/P10. AUD-05 y AUD-06 siguen postergados. El borrador queda abierto para registrar el despliegue en Railway.

## Propuesta revisada

ChatGPT propuso inicialmente una arquitectura con Services y Repositories independientes. Cuestioné esa propuesta y elegí un MVC ligero porque me pareció más proporcional al alcance del desafío y ya tenía experiencia trabajando con MVC.

## Prompts clave

El pedido de P07 para conectar el formulario y el listado con jQuery y Ajax es candidato. La selección definitiva de prompts queda pendiente.

## Aprendizajes

Pendiente de completar a partir de la experiencia durante la prueba.
