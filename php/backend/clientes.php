<?php
include("../conexion/conexion_bdcotizacion_lot.php");

header('Content-Type: application/json');

if (!empty($_GET['ruc_dni'])) {
    $ruc_dni = $_GET['ruc_dni'];
   $sql = "SELECT id_cliente, nombres, apellidos, ruc_dni, email_actual, celular_actual AS telefono, direccion_actual AS direccion, persona_responsable AS persona_contacto
        FROM cliente 
        WHERE ruc_dni = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $ruc_dni);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($data = $result->fetch_assoc()) {
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Cliente no encontrado']);
    }
} else {
    echo json_encode(['error' => 'No se proporcionó RUC/DNI']);
}
?>
