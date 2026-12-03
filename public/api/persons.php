<?php

declare(strict_types=1);

use App\Config\Database;
use App\Models\Person;
use App\Validators\PersonValidator;
use App\Controllers\PersonController;

require_once __DIR__ . '/../../app/Config/Database.php';
require_once __DIR__ . '/../../app/Models/Person.php';
require_once __DIR__ . '/../../app/Validators/PersonValidator.php';
require_once __DIR__ . '/../../app/Controllers/PersonController.php';

ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $body): never
{
    $json = json_encode(
        $body,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    http_response_code($status);

    echo $json;
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');

        respond(405, [
            'success' => false,
            'message' => 'Método HTTP no permitido.',
        ]);
    }

    if ($method === 'GET') {
        $page = filter_var(
            $_GET['page'] ?? '1',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($page === false) {
            respond(400, [
                'success' => false,
                'message' => 'El número de página no es válido.',
            ]);
        }
    }

    if ($method === 'POST') {
        $contentType = strtolower(trim(explode(
            ';',
            $_SERVER['CONTENT_TYPE'] ?? ''
        )[0]));

        if ($contentType !== 'application/x-www-form-urlencoded') {
            respond(415, [
                'success' => false,
                'message' => 'Formato de solicitud no soportado.',
            ]);
        }
    }

    $pdo = Database::connect();

    $person = new Person($pdo);
    $validator = new PersonValidator();

    $controller = new PersonController(
        $person,
        $validator
    );

    $response = match ($method) {
        'GET' => $controller->index($page),
        'POST' => $controller->store($_POST),
    };

    respond($response['status'], $response['body']);

} catch (Throwable $exception) {
    error_log(sprintf(
        'Persons API error: %s (code: %s)',
        get_class($exception),
        (string) $exception->getCode()
    ));

    respond(500, [
        'success' => false,
        'message' => 'Ocurrió un error inesperado. Intentá nuevamente.',
    ]);
}
