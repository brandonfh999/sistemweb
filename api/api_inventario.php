<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once '../conexion/conexion.php';

$metodo = $_SERVER['REQUEST_METHOD'];

switch($metodo){

    // LISTAR
    case 'GET':
        $consulta = $pdo->query("SELECT * FROM tbl_inventario ORDER BY cod_inventario ASC");
        $fila = $consulta->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($fila);
        break;

    // GUARDAR
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $sql = "INSERT INTO tbl_inventario(pro_inventario, can_inventario, val_inventario, est_inventario)
                VALUES(:pro, :can, :val, :est)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':pro' => $data['pro_inventario'],
            ':can' => $data['can_inventario'],
            ':val' => $data['val_inventario'],
            ':est' => $data['est_inventario'] ?? 1
        ]);
        echo json_encode(["status"=>"ok","mensaje"=>"Producto guardado correctamente"]);
        break;

    // EDITAR
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $sql = "UPDATE tbl_inventario 
                SET pro_inventario=:pro,
                    can_inventario=:can,
                    val_inventario=:val,
                    est_inventario=:est
                WHERE cod_inventario=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':pro' => $data['pro_inventario'],
            ':can' => $data['can_inventario'],
            ':val' => $data['val_inventario'],
            ':est' => $data['est_inventario'],
            ':id'  => $data['cod_inventario']
        ]);
        echo json_encode(["status"=>"ok","mensaje"=>"Producto actualizado correctamente"]);
        break;

    // ELIMINAR
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $sql = "DELETE FROM tbl_inventario WHERE cod_inventario=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $data['cod_inventario']]);
        echo json_encode(["status"=>"ok","mensaje"=>"Producto eliminado correctamente"]);
        break;
}
?>
