# RedEMC-Challenge

[Probar la aplicación en Railway](https://redemc-challenge-production.up.railway.app/) · [Repositorio en GitHub](https://github.com/guzman126/RedEMC-Challenge)

Prueba técnica para RedEMC. Permite registrar personas y consultar el listado público. Utilizá únicamente datos ficticios.

## Funcionalidades

- Alta por Ajax con validación en el navegador y en el servidor. Los errores aparecen junto al campo correspondiente y se conservan los valores ingresados.
- Nombre obligatorio de hasta 150 caracteres Unicode: letras, marcas combinantes asociadas a una letra y espacios. Email obligatorio de hasta 254 caracteres con formato validado por regex y unicidad sin distinguir mayúsculas. Teléfono opcional y único cuando se proporciona: exactamente nueve dígitos, comenzando con `09`.
- Fecha de inserción automática. El listado muestra la hora de Uruguay y ordena por fecha e ID descendentes. Después de un alta vuelve a la primera página sin recargar el documento.
- Paginación de ocho registros, con controles adaptables al ancho disponible. Los registros anteriores siguen visibles mientras se carga la siguiente página.

## Stack y estructura

HTML5, CSS, Bootstrap 5.3.3, JavaScript y jQuery 3.7.1 en el navegador. PHP nativo orientado a objetos con Apache, PDO y MySQL en el servidor. En producción se verificaron PHP 8.4.28 y MySQL 8.4.13.

| Ruta | Responsabilidad |
|---|---|
| `public/index.php` y `app/Views/persons/index.php` | Entrada web y vista del formulario y el listado. Apache expone únicamente `public/`. |
| `public/assets/` | Estilos, logo, validación del formulario e integración Ajax. Bootstrap y jQuery se cargan desde CDN con versiones fijas e integridad SRI. |
| `public/api/persons.php` | Entrada HTTP de la API. Comprueba el método y el formato y devuelve JSON. |
| `app/Controllers/PersonController.php` | Coordina validación, duplicados, alta y paginación. |
| `app/Validators/PersonValidator.php` | Aplica las reglas de entrada en el servidor. |
| `app/Models/Person.php` y `app/Config/Database.php` | Consultas parametrizadas y conexión PDO con `utf8mb4` y sesión en UTC. |
| `database/schema.sql` | Define la tabla, los índices únicos y el índice de ordenamiento. |

MySQL protege la unicidad incluso ante altas simultáneas. Los teléfonos omitidos se guardan como `NULL`. El frontend inserta los valores recibidos como texto y el endpoint evita exponer detalles de excepciones.

## Ejecución local

Necesitás Git, Docker con Compose v2 y el puerto local 8080 disponible. Desde una copia nueva:

```sh
git clone https://github.com/guzman126/RedEMC-Challenge.git
cd RedEMC-Challenge
cp .env.example .env
```

En `.env`, conservá el host `db`, el puerto `3306`, la base `redemc` y el usuario `redemc_app`. Asigná contraseñas locales distintas a `DB_PASSWORD` y `MYSQL_ROOT_PASSWORD`. Git ignora este archivo.

```sh
docker compose build
docker compose up -d --wait
docker compose ps
docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" exec mysql --user="$MYSQL_USER" --database="$MYSQL_DATABASE"' < database/schema.sql
curl -i 'http://127.0.0.1:8080/api/persons.php?page=1'
```

La importación usa la cuenta de aplicación creada por la imagen MySQL local. Antes de la primera alta, el GET debe responder HTTP 200 con este JSON:

```json
{"success":true,"data":[],"pagination":{"page":1,"pageSize":8,"total":0,"totalPages":1}}
```

Abrí el formulario en [localhost:8080](http://127.0.0.1:8080/). Para detener el entorno usá `docker compose down`. El volumen `mysql_data` conserva la base; `docker compose down -v` elimina ese volumen y sus datos.

## API

| Solicitud a `/api/persons.php` | Respuesta |
|---|---|
| `GET`, con `page` opcional (entero positivo, por defecto 1) | `200`. Devuelve `success`, `data` con `id`, `name`, `email`, `phone` y `created_at` por persona, y `pagination` con la página efectiva. Si se supera la última página, devuelve esa última. |
| `POST`, cuerpo `application/x-www-form-urlencoded` con `name`, `email` y `phone` opcional | `201`. Devuelve `success: true`, un mensaje y el identificador en `data.id`. |

Los errores devuelven `success: false`. Los códigos `409` (dato duplicado) y `422` (validación) incluyen un objeto `errors` por campo. Los demás incluyen `message`: `400` para página inválida, `405` para método no admitido, `415` para formato de POST no admitido y `500` para un error interno.

## Despliegue en Railway

1. Creá el proyecto y conectá un servicio al repositorio GitHub, rama `main`, con la raíz del repositorio como contexto. Railway construye el `Dockerfile` existente. La imagen incluye `app/` y `public/`.
2. Agregá al mismo proyecto un servicio llamado `MySQL`, con MySQL 8.4, base `railway` y un volumen persistente para `/var/lib/mysql`. La aplicación se conecta por la red privada del proyecto al puerto 3306.
3. Con Railway CLI instalado, ejecutá `railway login`, `railway link` y seleccioná el proyecto y el entorno. Abrí `railway ssh --service MySQL`. Dentro del contenedor, iniciá el cliente con `mysql -u root -p railway` e ingresá la contraseña administrativa cuando la solicite. [Referencia de Railway CLI](https://docs.railway.com/cli/ssh)
4. En esa sesión MySQL, ejecutá `SELECT VERSION();` y `SHOW COLLATION LIKE 'utf8mb4_0900_as_ci';`. Pegá y ejecutá el contenido de [database/schema.sql](database/schema.sql) desde tu copia del repositorio. Verificá la tabla con `SHOW CREATE TABLE persons;` y los índices con `SHOW INDEX FROM persons;`.
5. Desde la misma sesión administrativa, ejecutá el siguiente SQL una vez para crear la cuenta de la aplicación. Guardá la contraseña que devuelve MySQL para cargarla en el servicio PHP.

```sql
CREATE USER 'redemc_app'@'%' IDENTIFIED BY RANDOM PASSWORD;
GRANT SELECT, INSERT ON railway.persons TO 'redemc_app'@'%';
SHOW GRANTS FOR 'redemc_app'@'%';
```

6. En el dashboard del servicio PHP, configurá estas variables. Reemplazá el marcador de contraseña por el valor generado. Las referencias usan el nombre del servicio `MySQL`.

```dotenv
DB_HOST=${{MySQL.RAILWAY_PRIVATE_DOMAIN}}
DB_PORT=3306
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=redemc_app
DB_PASSWORD=<contraseña generada para el usuario>
PORT=80
```

7. Aplicá las variables, desplegá el servicio PHP y generá su dominio público HTTPS con destino al puerto 80 de Apache. Abrí el formulario y consultá el endpoint. Para este despliegue:

```sh
curl -i 'https://redemc-challenge-production.up.railway.app/api/persons.php?page=1'
```

## Verificaciones realizadas

El desarrollador verificó manualmente el formulario en Chrome y Safari, incluidos mensajes por campo, navegación con teclado y adaptación a pantallas pequeñas. Pasaron los 14 casos de integración del formulario y los 12 de paginación. Firefox quedó sin probar.

En una instancia Compose independiente se comprobó que la imagen web funcionaba sin bind mounts, que el esquema inicializaba una base vacía y que un alta persistía después de refrescar. En Railway se verificaron la respuesta inicial con cero registros y los 15 casos de producción. El listado público actual refleja las altas posteriores.
