<?php $titulo = 'Iniciar sesión'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(Seguridad::token()); ?>">
    <title><?php echo e($titulo); ?> · Clínica Vet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body class="login">
<section class="welcome">
    <div class="brand"><img src="css/marca.png" alt="" width="44" height="44"> Clínica Vet.</div>
    <img class="pets" src="css/mascotas.png" alt="">
    <div><h2>Cuidamos a quienes<br>más quieres</h2><p>Citas, historial médico, vacunas y productos para tu mascota, todo en un solo lugar.</p></div>
</section><main class="login-stage">
<div class="login-box card-soft">
    <div class="card-body-pad">
         <!-- FORMULARIO 1: INICIAR SESIÓN -->
        <div id="bloqueLogin">
            <h1 class="h4 mb-1">Bienvenido de nuevo</h1>
            <p class="text-muted mb-3">Ingresa con tu correo y contraseña</p>
            <?php if (!empty($expirada)): ?>
                <div class="alert alert-warning rounded-4 expira">Tu sesión expiró por 15 minutos de inactividad. Ingresa de nuevo.</div>
            <?php endif; ?>
            <div id="msg" class="alert alert-danger rounded-4 d-none"></div>
            <form id="formLogin" autocomplete="off">
                <?php echo Seguridad::campoToken(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="username" placeholder="tucorreo@ejemplo.com" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
                    <button class="eye" type="button" aria-label="Mostrar contraseña" aria-pressed="false"><i class="bi bi-eye"></i></button>
                </div>
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-box-arrow-in-right"></i> Ingresar</button>
            </form>
            <div class="text-center mt-3">
                <span class="text-muted small">¿Eres cliente nuevo?</span>
                <a href="#" id="btnIrRegistro" class="fw-semibold text-decoration-none ms-1" style="color: #0d6e6e;">Crear una cuenta</a>
            </div>
            <small class="session-note">Por seguridad, tu sesión se cierra tras 15 minutos de inactividad.</small>
        </div>

        <!-- FORMULARIO 2: CREAR CUENTA (CLIENTES NUEVOS) -->
        <div id="bloqueRegistro" class="d-none">
            <h1 class="h4 mb-1">Crea una cuenta nueva</h1>
            <p class="text-muted mb-3">Regístrate para gestionar tus mascotas</p>
            <div id="msgRegistro" class="alert alert-danger rounded-4 d-none"></div>
                        <form id="formRegistro" autocomplete="off">
                <?php echo Seguridad::campoToken(); ?>
                <div class="mb-2">
                    <label for="reg_dni" class="form-label">DNI (8 dígitos)</label>
                    <input type="text" class="form-control" id="reg_dni" name="dni" placeholder="12345678" maxlength="8" pattern="[0-9]{8}" required>
                </div>
                <div class="mb-2">
                    <label for="reg_nombre" class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" id="reg_nombre" name="nombre" placeholder="Ej. Juan Pérez" maxlength="100" required>
                </div>
                <div class="mb-2">
                    <label for="reg_email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="reg_email" name="email" placeholder="nombre@correo.com" maxlength="120" required>
                </div>
                <div class="row g-2 mb-2">
                <div class="col-5">
                    <label for="reg_telefono" class="form-label">Teléfono</label>
                    <input type="tel" class="form-control" id="reg_telefono" name="telefono" placeholder="987654321" maxlength="9" pattern="[0-9]{9}">
                </div>
                <div class="col-7">
                    <label for="reg_direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="reg_direccion" name="direccion" placeholder="Opcional" maxlength="200">
                </div>
            </div>
                <div class="mb-3">
                    <label for="reg_password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="reg_password" name="password" placeholder="Mínimo 6 caracteres" minlength="6" required>
                    <button class="eye" type="button" aria-label="Mostrar contraseña" aria-pressed="false"><i class="bi bi-eye"></i></button>
                </div>
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-person-plus"></i> Registrarme e ingresar</button>
            </form>

            <div class="text-center mt-3">
                <span class="text-muted small">¿Ya tienes cuenta?</span>
                <a href="#" id="btnIrLogin" class="fw-semibold text-decoration-none ms-1" style="color: #0d6e6e;">Inicia sesión</a>
            </div>
        </div>

    </div>
</div>
</main><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/app.js"></script>
<script src="js/interfaz.js"></script>
<script>
$(function() {
    $('#btnIrRegistro').on('click', function(e) {
        e.preventDefault();
        $('#bloqueLogin').addClass('d-none');
        $('#bloqueRegistro').removeClass('d-none');
        $('#msg, #msgRegistro').addClass('d-none');
    });

    $('#btnIrLogin').on('click', function(e) {
        e.preventDefault();
        $('#bloqueRegistro').addClass('d-none');
        $('#bloqueLogin').removeClass('d-none');
        $('#msg, #msgRegistro').addClass('d-none');
    });
    
    $('#bloqueRegistro .eye').on('click', function(e) {
        e.preventDefault();
        const $input = $('#reg_password');
        const $icon = $(this).find('i');
        const esPassword = $input.attr('type') === 'password';

        $input.attr('type', esPassword ? 'text' : 'password');
        $icon.toggleClass('bi-eye bi-eye-slash');
        $(this).attr('aria-pressed', esPassword);
    });

    $('#formRegistro').on('submit', function(e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        const $msg = $('#msgRegistro');
        $btn.prop('disabled', true);
        $msg.addClass('d-none');

        $.ajax({
            url: 'index.php?controller=auth&action=register',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.ok) {
                    window.location.href = res.redirect || 'index.php?controller=inicio&action=panel';
                } else {
                    $msg.text(res.mensaje || 'Error al crear la cuenta.').removeClass('d-none');
                    $btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                const err = xhr.responseJSON?.mensaje || 'Ocurrió un error en el servidor.';
                $msg.text(err).removeClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });
});
</script>
</body>
</html>
