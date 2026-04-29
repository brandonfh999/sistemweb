<?php
session_start();
header('Content-Type: application/json');
include_once '../conexion/conexion.php';

try {
    $cedula   = $_POST['cedula']   ?? '';
    $nombre   = $_POST['nombre']   ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $celular  = $_POST['telefono'] ?? '';
    $nick     = $_POST['nick']     ?? '';
    $clave    = $_POST['clave']    ?? '';

    if (!$cedula || !$nombre || !$apellido || !$nick || !$clave) {
        echo json_encode(["success" => false, "mensaje" => "Complete todos los campos"]);
        exit;
    }

    // Verificar si la cédula ya existe
    $check = $pdo->prepare("SELECT COUNT(*) FROM tbl_persona WHERE ce_persona = ?");
    $check->execute([$cedula]);
    if ($check->fetchColumn() > 0) {
        echo json_encode(["success" => false, "mensaje" => "La cédula ya está registrada"]);
        exit;
    }

    // Verificar si el nickname ya existe
    $checkNick = $pdo->prepare("SELECT COUNT(*) FROM tbl_usuario WHERE ni_user = ?");
    $checkNick->execute([$nick]);
    if ($checkNick->fetchColumn() > 0) {
        echo json_encode(["success" => false, "mensaje" => "El nickname ya está en uso"]);
        exit;
    }

    // Generar código de usuario
    $consulta = $pdo->query("SELECT COUNT(id_user) AS total FROM tbl_usuario");
    $fila = $consulta->fetch();
    $contador = $fila['total'] + 1;
    $codigo = "USER-" . str_pad($contador, 5, "0", STR_PAD_LEFT);

    // Insertar persona
    $stmt1 = $pdo->prepare("INSERT INTO tbl_persona (ce_persona, no_persona, ap_persona, mo_persona) VALUES (?,?,?,?)");
    $stmt1->execute([$cedula, $nombre, $apellido, $celular]);

    // Insertar usuario
    $stmt2 = $pdo->prepare("INSERT INTO tbl_usuario (id_user, ce_user, ni_user, cl_user, es_user) VALUES (?,?,?,?,1)");
    $stmt2->execute([$codigo, $cedula, $nick, $clave]);

    echo json_encode(["success" => true, "mensaje" => "Usuario registrado correctamente"]);

} catch (Exception $e) {
    echo json_encode(["success" => false, "mensaje" => "Error: " . $e->getMessage()]);
}
?>
