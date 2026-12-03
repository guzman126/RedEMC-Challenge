<?php

declare(strict_types=1);

namespace App\Validators;

final class PersonValidator
{
    private const NAME_PATTERN = '/\A(?:\p{L}\p{M}*| )+\z/u';

    private const EMAIL_PATTERN =
        '~\A(?=[^@]{1,64}@)[a-z0-9!#$%&\x27*+/=?^_`{|}\x7e-]+(?:\.[a-z0-9!#$%&\x27*+/=?^_`{|}\x7e-]+)*@(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}\z~i';

    private const PHONE_PATTERN = '/\A09[0-9]{7}\z/';

    public function validate(array $data): array
    {
        $errors = [];

        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;

        // Name validation
        if ($name === null || (is_string($name) && trim($name) === '')) {
            $errors['name'] = 'El nombre es obligatorio.';
        } elseif (!is_string($name) || !preg_match(self::NAME_PATTERN, $name)) {
            $errors['name'] = 'El nombre solo puede contener letras y espacios.';
        } elseif (mb_strlen($name) > 150) {
            $errors['name'] = 'El nombre no puede superar los 150 caracteres.';
        }

        // Email validation
        if ($email === null || (is_string($email) && trim($email) === '')) {
            $errors['email'] = 'El email es obligatorio.';
        } elseif (!is_string($email) || strlen($email) > 254) {
            $errors['email'] = 'Ingresá un email válido de hasta 254 caracteres.';
        } elseif (!preg_match(self::EMAIL_PATTERN, $email)) {
            $errors['email'] = 'Ingresá un email con formato válido.';
        }

        // Phone validation
        if ($phone !== null && $phone !== '') {
            if (!is_string($phone) || !preg_match(self::PHONE_PATTERN, $phone)) {
                $errors['phone'] = 'El teléfono debe contener 9 dígitos y comenzar con 09.';
            }
        }

        return $errors;
    }
}
