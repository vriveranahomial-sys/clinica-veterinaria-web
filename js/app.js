$(function () {

    $.ajaxSetup({
        headers: { 'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content') }
    });

    $(document).ajaxError(function (ev, xhr) {
        var r = xhr.responseJSON;
        if (r && r.redirect && (xhr.status === 401 || xhr.status === 403)) {
            window.location.href = r.redirect;
        }
    });

    function mostrar(texto, ok) {
        $('#msg').removeClass('d-none alert-success alert-danger')
                 .addClass(ok ? 'alert-success' : 'alert-danger').text(texto);
    }
    function errorAjax(xhr) {
        var r = xhr.responseJSON;
        mostrar(r && r.mensaje ? r.mensaje : 'Error de comunicación con el servidor.', false);
    }

    $('#formLogin').on('submit', function (e) {
        e.preventDefault();
        var $btn = $(this).find('button[type=submit]').prop('disabled', true);
        $.post('index.php?controller=auth&action=authenticate', $(this).serialize())
            .done(function (r) { window.location.href = r.redirect; })
            .fail(function (xhr) { errorAjax(xhr); $btn.prop('disabled', false); });
    });

    $('#btnLogout').on('click', function () {
        $.post('index.php?controller=auth&action=logout')
            .done(function (r) { window.location.href = r.redirect; });
    });

    $(document).on('click', '.btn-eliminar', function () {
        var $btn = $(this);
        if (!confirm('¿Eliminar ' + $btn.data('texto') + '?')) return;
        $.post($btn.data('url'), { id: $btn.data('id') })
            .done(function (r) {
                $btn.closest('tr').fadeOut(300, function () { $(this).remove(); });
                mostrar(r.mensaje, true);
            })
            .fail(errorAjax);
    });

    $('#filtro').on('input', function () {
        var q = $(this).val().toLowerCase();
        $('#tabla tbody tr').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
        });
    });
});

/* ---- Formulario de usuario: la especialidad solo aplica al rol Veterinario ---- */
$(function () {
    function alternarEspecialidad() {
        var esVet = $('#rol_id option:selected').data('nombre') === 'Veterinario';
        $('#bloqueEspecialidad').toggle(esVet);
        $('#especialidad_id').prop('required', esVet);
    }
    if ($('#rol_id').length) {
        $('#rol_id').on('change', alternarEspecialidad);
        alternarEspecialidad();
    }
});


/* ---- Citas: horas libres (AJAX) y botones confirmar/cancelar ---- */
$(function () {
    function aviso(texto, ok) {
        $('#msg').removeClass('d-none alert-success alert-danger')
                 .addClass(ok ? 'alert-success' : 'alert-danger').text(texto);
    }

    function cargarHoras() {
        var $h = $('#hora');
        if (!$h.length) return;
        var vet = $('#veterinario_id').val(), fecha = $('#fecha').val();
        if (!vet || !fecha) {
            $h.html('<option value="">Elige veterinario y fecha...</option>');
            return;
        }
        $.getJSON('index.php?controller=cita&action=horas', { veterinario_id: vet, fecha: fecha })
            .done(function (r) {
                var sel = $h.attr('data-sel') || '';
                var html = r.horas.length ? '<option value="">Selecciona una hora...</option>'
                                          : '<option value="">Sin horas libres ese día</option>';
                $.each(r.horas, function (i, hora) {
                    html += '<option value="' + hora + '"' + (hora === sel ? ' selected' : '') + '>' + hora + '</option>';
                });
                $h.html(html).attr('data-sel', '');
            })
            .fail(function () { $h.html('<option value="">Error al cargar horas</option>'); });
    }
    if ($('#hora').length) {
        $('#veterinario_id, #fecha').on('change', cargarHoras);
        cargarHoras();
    }

    $(document).on('click', '.btn-cita', function () {
        var $b = $(this);
        if (!confirm($b.data('confirmar'))) return;
        $b.prop('disabled', true);
        $.post($b.data('url'), { id: $b.data('id') })
            .done(function () { window.location.reload(); })
            .fail(function (xhr) {
                var r = xhr.responseJSON;
                aviso(r && r.mensaje ? r.mensaje : 'Error de comunicación con el servidor.', false);
                $b.prop('disabled', false);
            });
    });
});


/* ---- Productos: actualizar stock desde la lista (AJAX) ---- */
$(function () {
    $(document).on('click', '.btn-stock', function () {
        var $fila = $(this).closest('tr');
        var $inp = $fila.find('.stock-input');
        var $btn = $(this).prop('disabled', true);
        $.post('index.php?controller=producto&action=stock', { id: $inp.data('id'), stock: $inp.val() })
            .done(function (r) {
                $inp.val(r.stock);
                $fila.find('.stock-count').text(r.stock + ' u.');
                var meter = $fila.find('.stock-meter').get(0);
                if (meter) { meter.max = Math.max(meter.max, r.stock); meter.value = r.stock; }
                $fila.find('.stock-ok').toggleClass('d-none', !!r.alerta || !$fila.find('.badge-activo').not('.stock-ok').length);
                $fila.find('.alerta-stock').toggleClass('d-none', !r.alerta).text(r.stock == 0 ? 'Agotado' : 'Stock bajo');
                $('#msg').removeClass('d-none alert-danger').addClass('alert-success').text(r.mensaje);
            })
            .fail(function (xhr) {
                var r = xhr.responseJSON;
                $('#msg').removeClass('d-none alert-success').addClass('alert-danger').text(r && r.mensaje ? r.mensaje : 'Error de comunicación con el servidor.');
            })
            .always(function () { $btn.prop('disabled', false); });
    });
});

/* ---- Ventas: filas dinámicas y total ---- */
$(function () {
    var $form = $('#formVenta');
    if (!$form.length) return;
    var $tbody = $('#tablaVenta tbody');
    var plantilla = document.getElementById('plantillaFila');

    function soles(n) { return 'S/ ' + n.toFixed(2); }

    function recalcular() {
        var total = 0;
        $tbody.find('tr').each(function () {
            var $opt = $(this).find('.sel-producto option:selected');
            var precio = parseFloat($opt.data('precio')) || 0;
            var stock = parseInt($opt.data('stock'), 10) || 0;
            var $c = $(this).find('.inp-cantidad');
            $c.attr('max', stock > 0 ? stock : null);
            var cant = parseInt($c.val(), 10) || 0;
            var sub = precio * cant;
            total += sub;
            $(this).find('.celda-precio').text(soles(precio));
            $(this).find('.celda-subtotal').text(soles(sub));
        });
        $('#totalVenta').text(soles(total));
        var vacio = !$tbody.find('tr').length;
        $('#carritoVacio').toggle(vacio);
        $form.find('button[type=submit]').prop('disabled', vacio || total <= 0);
    }

    function agregarFila(pid, cant) {
        var $fila = $(plantilla.content.cloneNode(true));
        if (pid) $fila.find('.sel-producto').val(String(pid));
        if (cant) $fila.find('.inp-cantidad').val(cant);
        $tbody.append($fila);
        recalcular();
    }

    $('#btnAgregarFila').on('click', function () { agregarFila(); });
    $tbody.on('change input', '.sel-producto, .inp-cantidad', recalcular);
    $tbody.on('click', '.btn-quitar', function () {
        $(this).closest('tr').remove();

        recalcular();
    });

    var filas = [];
    try { filas = JSON.parse($form.attr('data-filas') || '[]'); } catch (e) {}
    if (filas.length) { $.each(filas, function (i, f) { agregarFila(f.producto_id, f.cantidad); }); }
    else { recalcular(); }
    $('.catalog-add').on('click', function () {
        var id = String(this.dataset.producto);
        var existente = $tbody.find('.sel-producto').filter(function () { return this.value === id; }).first();
        if (!existente.length) { agregarFila(id, 1); return; }
        var cantidad = existente.closest('tr').find('.inp-cantidad');
        cantidad.val(Math.min(Number(cantidad.val()) + 1, Number(cantidad.attr('max'))));
        recalcular();
    });
});
