# Uso de IA en RedEMC-Challenge

## Herramientas y decisiones

Usé ChatGPT para interpretar la consigna y discutir la arquitectura. Su primera propuesta separaba Services y Repositories. Elegí un MVC ligero porque para registrar y listar personas me alcanzaba con un controlador, un modelo y un validador, y ya tenía experiencia trabajando con MVC.

ChatGPT me ayudó a diseñar la tabla y a generar el código del backend PHP. Escribí y ejecuté el esquema SQL, incorporé el código PHP manualmente y probé el endpoint desde la terminal. Usé Codex para configurar Docker e implementar el maquetado, la integración Ajax y la paginación. Al probar el listado detecté un salto visual entre páginas. Pedí que las filas anteriores siguieran visibles mientras llegaba la respuesta y verifiqué la corrección.

En Safari, los campos inválidos tenían el borde rojo, pero algunos mensajes quedaban ocultos. Con ayuda de ChatGPT inspeccioné el DOM y el estilo calculado. El texto estaba presente y tenía `display: none`. Probé `d-block` en la consola antes de pedirle a Codex que incorporara el cambio. Después lo verifiqué en Safari y Chrome.

Revisé con ChatGPT los seis hallazgos de la auditoría de Codex. Elegí corregir cuatro: instalación desde cero, nombres Unicode, disponibilidad de JavaScript y truncamiento de campos. Postergué dos mejoras opcionales de experiencia de usuario. Hice personalmente el despliegue en Railway con asistencia de ChatGPT: conecté GitHub, inicialicé MySQL, limité la cuenta de la aplicación a lectura e inserción sobre la tabla y verifiqué los 15 casos de producción.

## Prompts clave

Seleccioné estos fragmentos textuales de mis pedidos a Codex:

- **Integración Ajax.** «Ejecutar loadPersons(1) para consultar nuevamente los registros desde MySQL.» Definí cómo debía aparecer el alta en el listado.
- **Auditoría.** «No implementes ninguna corrección hasta que yo revise los hallazgos y decida cuáles aplicar.» Esto me permitió evaluar el impacto de cada propuesta antes de modificar el proyecto.
- **Compatibilidad con Safari.** «Esto confirma que las validaciones funcionan y que los mensajes se generan correctamente. El problema está en su visualización.» Compartí el diagnóstico que había comprobado en DevTools para acotar la corrección.

## Aprendizaje personal pendiente de confirmación

Antes de entregar, elegiré la opción que refleje mi experiencia y la redactaré con mis palabras:

- Cómo distinguir un error de validación de un problema de CSS comprobando el texto del DOM y el estilo calculado en Safari.
- Cómo distinguir los permisos necesarios para crear el esquema de los que necesita el formulario en producción, al comprobar que `SELECT` e `INSERT` alcanzaban para listar y registrar personas.
