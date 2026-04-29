(function () {

    var modal = new bootstrap.Modal(document.getElementById('modalProducto'));

    // Cargar al iniciar
    cargarInventario();

    // =====================
    // LISTAR
    // =====================
    function cargarInventario() {
        $.ajax({
            url: '../api/api_inventario.php',
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                let filas = '';
                data.forEach(function (emp) {
                    let estado = emp.est_inventario == 1
                        ? '<span class="badge bg-success">Activo</span>'
                        : '<span class="badge bg-danger">Inactivo</span>';
                    filas += `
                    <tr>
                        <td>${emp.cod_inventario}</td>
                        <td>${emp.pro_inventario}</td>
                        <td>${emp.can_inventario}</td>
                        <td>${emp.val_inventario}</td>
                        <td class="text-center">${estado}</td>
                        <td class="text-center">
                            <button class="btn btn-info btn-sm btn_editar" data-id="${emp.cod_inventario}">Editar</button>
                            <button class="btn btn-danger btn-sm btn_eliminar" data-id="${emp.cod_inventario}">Eliminar</button>
                        </td>
                    </tr>`;
                });
                $('#tablainventario').html(filas);
            },
            error: function () {
                console.log("Error al cargar inventario");
            }
        });
    }

    // =====================
    // NUEVO - abrir modal limpio
    // =====================
    $('#btn_nuevo').click(function () {
        $('#modalTitulo').text('Nuevo Producto');
        $('#f_cod, #f_producto, #f_cantidad, #f_valor').val('');
        $('#f_estado').val('1');
        $('#msg_modal').addClass('d-none');
        modal.show();
    });

    // =====================
    // GUARDAR o ACTUALIZAR
    // =====================
    $('#btn_guardar').click(function () {
        let cod      = $('#f_cod').val();
        let producto = $('#f_producto').val().trim();
        let cantidad = $('#f_cantidad').val();
        let valor    = $('#f_valor').val();
        let estado   = $('#f_estado').val();

        if (!producto || cantidad === '' || valor === '') {
            mostrarMsgModal('danger', 'Complete todos los campos');
            return;
        }

        let datos = {
            pro_inventario: producto,
            can_inventario: cantidad,
            val_inventario: valor,
            est_inventario: estado
        };

        if (cod) {
            // EDITAR
            datos.cod_inventario = cod;
            $.ajax({
                url: '../api/api_inventario.php',
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(datos),
                dataType: 'json',
                success: function (res) {
                    mostrarMsgModal('success', res.mensaje);
                    cargarInventario();
                    setTimeout(() => modal.hide(), 1000);
                }
            });
        } else {
            // NUEVO
            $.ajax({
                url: '../api/api_inventario.php',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(datos),
                dataType: 'json',
                success: function (res) {
                    mostrarMsgModal('success', res.mensaje);
                    cargarInventario();
                    setTimeout(() => modal.hide(), 1000);
                }
            });
        }
    });

    // =====================
    // EDITAR - cargar datos en modal
    // =====================
    $(document).on('click', '.btn_editar', function () {
        let id = $(this).data('id');
        // Buscar la fila en la tabla para prellenar
        let fila = $(this).closest('tr');
        let celdas = fila.find('td');

        $('#modalTitulo').text('Editar Producto');
        $('#f_cod').val(id);
        $('#f_producto').val($(celdas[1]).text().trim());
        $('#f_cantidad').val($(celdas[2]).text().trim());
        $('#f_valor').val($(celdas[3]).text().trim());
        // Estado según el badge
        let esActivo = $(celdas[4]).find('.badge').hasClass('bg-success') ? '1' : '0';
        $('#f_estado').val(esActivo);
        $('#msg_modal').addClass('d-none');
        modal.show();
    });

    // =====================
    // ELIMINAR
    // =====================
    $(document).on('click', '.btn_eliminar', function () {
        let id = $(this).data('id');
        if (!confirm('¿Está seguro de eliminar este producto?')) return;

        $.ajax({
            url: '../api/api_inventario.php',
            type: 'DELETE',
            contentType: 'application/json',
            data: JSON.stringify({ cod_inventario: id }),
            dataType: 'json',
            success: function (res) {
                cargarInventario();
            }
        });
    });

    function mostrarMsgModal(tipo, texto) {
        $('#msg_modal')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert alert-' + tipo)
            .text(texto);
    }

})();
