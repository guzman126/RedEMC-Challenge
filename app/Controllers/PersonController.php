<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Person;
use App\Validators\PersonValidator;
use PDOException;

final class PersonController
{
    private const PAGE_SIZE = 8;

    public function __construct(
        private Person $person,
        private PersonValidator $validator
    ) {
    }

    public function index(int $page = 1): array
    {
        $total = $this->person->count();

        $totalPages = max(
            1,
            (int) ceil($total / self::PAGE_SIZE)
        );

        $page = max(1, min($page, $totalPages));

        $offset = ($page - 1) * self::PAGE_SIZE;

        $persons = $this->person->findPage(
            self::PAGE_SIZE,
            $offset
        );

        return [
            'status' => 200,
            'body' => [
                'success' => true,
                'data' => $persons,
                'pagination' => [
                    'page' => $page,
                    'pageSize' => self::PAGE_SIZE,
                    'total' => $total,
                    'totalPages' => $totalPages,
                ],
            ],
        ];
    }

    public function store(array $data): array
    {
        $errors = $this->validator->validate($data);

        if (!empty($errors)) {
            return $this->errorResponse(422, $errors);
        }

        $name = trim($data['name']);
        $email = $data['email'];
        $phone = $data['phone'] ?? null;

        if ($phone === '') {
            $phone = null;
        }

        $errors = $this->checkDuplicates($email, $phone);

        if (!empty($errors)) {
            return $this->errorResponse(409, $errors);
        }

        try {
            $id = $this->person->create(
                $name,
                $email,
                $phone
            );
        } catch (PDOException $exception) {
            // Handle duplicate entries caused by concurrent requests.
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                $errors = $this->checkDuplicates($email, $phone);

                if (!empty($errors)) {
                    return $this->errorResponse(409, $errors);
                }
            }

            throw $exception;
        }

        return [
            'status' => 201,
            'body' => [
                'success' => true,
                'message' => 'Persona registrada correctamente.',
                'data' => [
                    'id' => $id,
                ],
            ],
        ];
    }

    private function checkDuplicates(string $email, ?string $phone): array {
        $errors = [];

        if ($this->person->emailExists($email)) {
            $errors['email'] = 'Este email ya está registrado.';
        }

        if ($phone !== null && $this->person->phoneExists($phone)) {
            $errors['phone'] = 'Este teléfono ya está registrado.';
        }

        return $errors;
    }

    private function errorResponse(int $status, array $errors): array {
        return [
            'status' => $status,
            'body' => [
                'success' => false,
                'errors' => $errors,
            ],
        ];
    }
}
