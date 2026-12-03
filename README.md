# RedEMC-Challenge

Prueba técnica para RedEMC con una arquitectura MVC ligera en PHP nativo orientado a objetos.

## Stack

HTML, CSS, Bootstrap, JavaScript/jQuery, PHP 8.4 con Apache y MySQL 8.4. La aplicación se conecta a MySQL mediante PDO.

## Desarrollo local

Se necesita Docker con el daemon en ejecución, Docker Compose v2 y el puerto local 8080 disponible. Ejecutá los comandos desde la raíz del repositorio.

En una copia nueva, ejecutá `cp .env.example .env`. En ese archivo, asigná dos contraseñas locales distintas a `DB_PASSWORD` (aplicación) y `MYSQL_ROOT_PASSWORD` (administración de MySQL). Conservá `DB_HOST=db`, `DB_PORT=3306`, `DB_DATABASE=redemc` y el usuario de aplicación de `DB_USERNAME`. Git ignora el archivo privado.

```sh
docker compose build
docker compose up -d
docker compose ps
```

Abrí [la aplicación local](http://127.0.0.1:8080/). Apache sirve `public/`. Los cambios locales en `app/` y `public/` se reflejan en el contenedor.

Para detener el entorno, ejecutá `docker compose down`. Los datos de MySQL se conservan en el volumen `mysql_data`. MySQL crea la base y el usuario con las variables de entorno al inicializar un volumen vacío. Cambiar las contraseñas en `.env` después de esa inicialización requiere actualizar también las cuentas en MySQL.

**Atención:** `docker compose down -v` elimina el volumen del proyecto y sus datos.
