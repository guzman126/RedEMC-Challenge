$(function () {
    'use strict';

    const API_URL = '/api/persons.php';
    const $form = $('#person-form');
    const $fields = $form.find('input');
    const $button = $('#submit-button');
    const buttonText = $button.text();
    const $message = $('#form-message');
    const $list = $('#persons-list');
    const template = document.getElementById('person-record');
    const dateFormatter = new Intl.DateTimeFormat('es-UY', {
        timeZone: 'America/Montevideo',
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit', hourCycle: 'h23'
    });
    let submitting = false;
    let listRequest = null;

    function clearErrors() {
        $fields.removeClass('is-invalid').removeAttr('aria-invalid');
        $form.find('.invalid-feedback').text('');
    }

    function showErrors(errors) {
        $fields.each(function () {
            const message = errors[this.name];
            if (message) {
                $(this).addClass('is-invalid').attr('aria-invalid', 'true');
                $('#' + this.id + '-error').text(message);
            }
        });
        $fields.filter('.is-invalid').first().trigger('focus');
    }

    function clearMessage() {
        $message.removeClass('alert alert-success alert-danger').text('');
    }

    function showMessage(message, type) {
        clearMessage();
        $message.addClass('alert alert-' + type).text(message);
    }

    function setSubmitting(isSubmitting) {
        submitting = isSubmitting;
        $fields.prop('readOnly', isSubmitting);
        $button.prop('disabled', isSubmitting).text(isSubmitting ? 'Registrando...' : buttonText);
    }

    function setListState(state) {
        $('#persons-state [data-state]').each(function () {
            this.hidden = this.dataset.state !== state;
        });
    }

    function formatDate(value) {
        const utcDate = new Date(value.replace(' ', 'T') + 'Z');
        return dateFormatter.format(utcDate);
    }

    function renderPersons(persons) {
        const fragment = document.createDocumentFragment();
        for (const person of persons) {
            const record = template.content.cloneNode(true);
            const $record = $(record);
            $record.find('[data-field="name"]').text(person.name);
            $record.find('[data-field="email"]').text(person.email);
            $record.find('[data-field="phone"]').text(person.phone ?? '—');
            $record.find('[data-field="created_at"]').text(formatDate(person.created_at));
            fragment.appendChild(record);
        }
        $list.children('.person-record').remove();
        $list[0].appendChild(fragment);
        setListState(persons.length ? null : 'empty');
    }

    function loadPersons(page = 1) {
        // Invalidar la referencia antes de abortar: abort() ejecuta callbacks.
        const previous = listRequest;
        listRequest = null;
        if (previous) previous.abort();

        $list.attr('aria-busy', 'true');
        setListState('loading');
        const request = $.ajax({ url: API_URL, method: 'GET', data: { page }, dataType: 'json' });
        listRequest = request;
        request.done(function (response) {
            if (request !== listRequest) return;
            renderPersons(response.data);
            const total = response.pagination.total;
            $('#persons-count').text(total + (total === 1 ? ' persona' : ' personas'));
        }).fail(function () {
            if (request === listRequest) setListState('error');
        }).always(function () {
            if (request === listRequest) {
                listRequest = null;
                $list.attr('aria-busy', 'false');
            }
        });
    }

    $form.on('submit', function (event) {
        event.preventDefault();
        if (submitting) return;

        clearErrors();
        clearMessage();
        const data = { name: $('#name').val(), email: $('#email').val(), phone: $('#phone').val() };
        const errors = validatePerson(data);
        if (Object.keys(errors).length) {
            showErrors(errors);
            return;
        }

        const failureMessage = 'No se pudo registrar a la persona. Intentá nuevamente.';
        setSubmitting(true);
        $.ajax({ url: API_URL, method: 'POST', data, dataType: 'json' })
            .done(function (response, textStatus, xhr) {
                if (xhr.status === 201 && response.success) {
                    $form[0].reset();
                    showMessage(response.message, 'success');
                    loadPersons(1);
                } else {
                    showMessage(failureMessage, 'danger');
                }
            })
            .fail(function (xhr) {
                if ((xhr.status === 409 || xhr.status === 422) && xhr.responseJSON?.errors) {
                    showErrors(xhr.responseJSON.errors);
                } else {
                    showMessage(failureMessage, 'danger');
                }
            })
            .always(function () {
                setSubmitting(false);
            });
    });

    loadPersons(1);
});
