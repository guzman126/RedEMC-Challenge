# Uso de IA en RedEMC-Challenge

## Herramientas utilizadas

Durante el desarrollo utilicé ChatGPT y Codex como herramientas de apoyo.

Usé ChatGPT principalmente para analizar la consigna, discutir alternativas de arquitectura, diseñar la base de datos y resolver dudas técnicas durante la implementación del backend. Incorporé manualmente el código PHP y fui verificando cada componente mediante pruebas desde la terminal.

Utilicé Codex para configurar el entorno Docker, implementar el maquetado inicial, integrar el formulario mediante Ajax, desarrollar la paginación y realizar una auditoría del proyecto. Complementé su trabajo con modificaciones visuales propias y pruebas manuales de las funcionalidades.

También utilicé ChatGPT como apoyo durante el despliegue en Railway, que realicé personalmente desde el dashboard y la terminal.

## Prompts clave

Estos son algunos fragmentos de los prompts que preparé con asistencia de ChatGPT y utilicé en Codex:

- **Integración Ajax:** «Ejecutar loadPersons(1) para consultar nuevamente los registros desde MySQL.» El objetivo era mantener el listado sincronizado con la base de datos sin recargar la página.
- **Auditoría:** «No implementes ninguna corrección hasta que yo revise los hallazgos y decida cuáles aplicar.» Busqué evaluar las propuestas antes de introducir cambios innecesarios.
- **Compatibilidad con Safari:** «Esto confirma que las validaciones funcionan y que los mensajes se generan correctamente. El problema está en su visualización.» Este diagnóstico permitió acotar la corrección al comportamiento visual del formulario.

## Propuestas rechazadas o corregidas

Inicialmente, ChatGPT propuso una arquitectura que incluía capas de Services y Repositories. Decidí no utilizarlas porque, considerando el alcance del proyecto y mi experiencia previa trabajando con MVC, entendí que agregar esas capas introduciría complejidad innecesaria.

Durante las pruebas también detecté un salto visual al cambiar de página. Solicité mantener los registros anteriores visibles hasta recibir la nueva respuesta Ajax.

Otro problema apareció en Safari, donde algunos mensajes de validación permanecían ocultos. Inspeccioné el DOM y comprobé desde la consola que agregar la clase `d-block` solucionaba el problema antes de solicitar su implementación definitiva.

## Aprendizaje

El desafío me permitió profundizar en la implementación de una arquitectura MVC con PHP nativo, entendiendo mejor algunas responsabilidades que habitualmente resuelve un framework.

También pude profundizar en el proceso de despliegue de una aplicación en Railway, particularmente en la comunicación mediante una red privada entre servicios, la configuración de variables de entorno y la creación de usuarios de base de datos con los permisos estrictamente necesarios para el funcionamiento de la aplicación.
