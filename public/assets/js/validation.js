const NAME_PATTERN = /^(?:\p{L}\p{M}*| )+$/u;

const EMAIL_PATTERN = /^(?=[^@]{1,64}@)[a-z0-9!#$%&'*+\/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+\/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i;

const PHONE_PATTERN = /^09[0-9]{7}$/;

function validatePerson(data) {
    const errors = {};

    const name = data.name ?? '';
    const email = data.email ?? '';
    const phone = data.phone ?? '';

    // Name validation
    if (typeof name !== 'string') {
        errors.name = 'El nombre solo puede contener letras y espacios.';
    } else if (name.trim() === '') {
        errors.name = 'El nombre es obligatorio.';
    } else if (!NAME_PATTERN.test(name)) {
        errors.name = 'El nombre solo puede contener letras y espacios.';
    } else if (Array.from(name).length > 150) {
        errors.name = 'El nombre no puede superar los 150 caracteres.';
    }

    // Email validation
    if (typeof email !== 'string') {
        errors.email = 'Ingresá un email con formato válido.';
    } else if (email.trim() === '') {
        errors.email = 'El email es obligatorio.';
    } else if (email.length > 254) {
        errors.email = 'Ingresá un email válido de hasta 254 caracteres.';
    } else if (!EMAIL_PATTERN.test(email)) {
        errors.email = 'Ingresá un email con formato válido.';
    }

    // Phone validation
    if (phone !== '') {
        if (typeof phone !== 'string' || !PHONE_PATTERN.test(phone)) {
            errors.phone = 'El teléfono debe contener 9 dígitos y comenzar con 09.';
        }
    }

    return errors;
}
