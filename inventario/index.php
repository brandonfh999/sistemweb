<?php
session_start();
if(!$_SESSION['3520046b263473a59e2fdb917026df5f8396e08a']){
    header('Location: ../index.php');
    return;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<div class="container-fluid">

    <div class="header">
        <div>
            <h1>Bienvenido 👋 <?php echo $usuario; ?></h1>
            <p style="color:#94a3b8;">Tu panel de control está listo</p>
        </div>
        <button class="btn">Empezar</button>
    </div>

    <div class="menu-icons mt-2">
        <a href="../dashboard.php" class="btn-icon bg1" title="Inicio"><i class="bi bi-house"></i></a>
        <a href="../inventario/" class="btn-icon bg1" title="Inventario"><i class="bi bi-truck"></i></a>
        <a href="#" class="btn-icon bg1"><i class="bi bi-truck"></i></a>
        <a href="#" class="btn-icon bg1"><i class="bi bi-truck"></i></a>
    </div>

    <div class="row bg-white">
        <div class="col-12 d-flex justify-content-end py-2 gap-2">
            <button class="btn btn-primary btn-sm" id="btn_nuevo">Nuevo</button>
            <button class="btn btn-secondary btn-sm" onclick="window.location='../dashboard.php'">Cerrar</button>
        </div>

        <div id="alerta_crud"></div>

        <div class="col-12">
            <table class="table table-hover table-bordered table-striped table-sm align-middle shadow-sm rounded">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Nro</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Valor</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tablainventario"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORMULARIO -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="modalTitulo" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="modalTitulo">Nuevo Producto</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="f_cod">
        <div class="mb-3">
          <label class="form-label">Producto</label>
          <input type="text" id="f_producto" class="form-control" placeholder="Nombre del producto">
        </div>
        <div class="mb-3">
          <label class="form-label">Cantidad</label>
          <input type="number" id="f_cantidad" class="form-control" min="0" placeholder="0">
        </div>
        <div class="mb-3">
          <label class="form-label">Valor</label>
          <input type="number" id="f_valor" class="form-control" step="0.01" min="0" placeholder="0.00">
        </div>
        <div class="mb-3">
          <label class="form-label">Estado</label>
          <select id="f_estado" class="form-select">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
          </select>
        </div>
        <div id="msg_modal" class="alert d-none"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-primary" id="btn_guardar">Guardar</button>
      </div>
    </div>
  </div>
</div>

<script src="../js/jquery.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/index.js"></script>
</body>
</html>
