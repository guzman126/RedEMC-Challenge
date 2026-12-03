<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de personas | RedEMC</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script defer src="/assets/js/validation.js"></script>
    <script defer src="/assets/js/app.js"></script>
</head>
<body>
<header class="site-header">
    <div class="container d-flex align-items-center gap-3 py-3 fw-bold">
        <img class="site-logo" src="/assets/img/redEMC-logo.png" width="1024" height="341" alt="">
        <span>Prueba de desarrollo</span>
    </div>
</header>
<main class="container py-4 py-lg-5">
    <h1 class="mb-4">Registro de personas</h1>
    <div class="row g-4 align-items-start">
        <section class="col-12 col-lg-4" aria-labelledby="form-title">
            <div class="panel p-3 p-sm-4">
                <h2 id="form-title">Nueva persona</h2>
                <p class="form-text mb-1">Los campos con asterisco (*) son obligatorios.</p>
                <p class="form-text mb-4">Aplicación de demostración. Utilizá únicamente datos ficticios, ya que los registros son visibles públicamente.</p>
                <form id="person-form" method="post" action="/api/persons.php" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="name">Nombre <span aria-hidden="true">*</span></label>
                        <input class="form-control" id="name" name="name" type="text" autocomplete="name"
                               required aria-describedby="name-error">
                        <div id="name-error" class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email <span aria-hidden="true">*</span></label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="email"
                               required aria-describedby="email-error">
                        <div id="email-error" class="invalid-feedback"></div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="phone">Teléfono <span class="optional">(opcional)</span></label>
                        <input type="tel" class="form-control" id="phone" name="phone" inputmode="numeric" placeholder="097680102" aria-describedby="phone-help phone-error">
                        <div id="phone-help" class="form-text">Si ingresás un teléfono, debe tener exactamente 9 dígitos, comenzar con 09 y escribirse sin espacios ni guiones.</div>
                        <div id="phone-error" class="invalid-feedback"></div>
                    </div>
                    <button id="submit-button" class="btn btn-primary w-100" type="submit" disabled>Registrar persona</button>
                    <div id="form-message" role="status" aria-live="polite">Para registrar personas se necesita JavaScript. Si el formulario sigue deshabilitado, verificá que esté activado y recargá la página.</div>
                </form>
            </div>
        </section>
        <section class="col-12 col-lg-8" aria-labelledby="list-title">
            <div class="panel">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 p-sm-4">
                    <h2 id="list-title" class="mb-0">Personas registradas</h2>
                    <span id="persons-count" class="count" aria-live="polite">0 personas</span>
                </div>
                <div class="record-grid list-head" aria-hidden="true">
                    <span>Nombre</span><span>Email</span><span>Teléfono</span><span>Fecha de inserción</span>
                </div>
                <div id="persons-list" aria-busy="false">
                    <div id="persons-state" role="status" aria-live="polite">
                        <p class="list-state" data-state="empty">Todavía no hay personas registradas.</p>
                        <p class="list-state" data-state="loading" hidden>Cargando personas…</p>
                        <p class="list-state" data-state="error" hidden>No se pudo cargar el listado.</p>
                    </div>
                </div>
                <template id="person-record">
                    <dl class="record-grid person-record">
                        <div><dt>Nombre</dt><dd data-field="name"></dd></div>
                        <div><dt>Email</dt><dd data-field="email"></dd></div>
                        <div><dt>Teléfono</dt><dd data-field="phone"></dd></div>
                        <div><dt>Fecha de inserción</dt><dd data-field="created_at"></dd></div>
                    </dl>
                </template>
                <nav id="pagination" aria-label="Páginas de personas" hidden>
                    <ul class="pagination flex-wrap justify-content-center gap-1 my-3"></ul>
                </nav>
            </div>
        </section>
    </div>
</main>
</body>
</html>
