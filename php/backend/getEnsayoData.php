<?php
include("../conexion/conexion_bdcotizacion_lot.php");

// Validación simple de parámetros GET
$tipoEnsayo = $_GET['tipoEnsayo'] ?? '';
$tipoMatriz = $_GET['tipoMatriz'] ?? '';

if (!empty($tipoEnsayo) && !empty($tipoMatriz)) {
    // Preparar consulta con mysqli incluyendo el campo 'ensayo'
    $stmt = $conexion->prepare("SELECT tipo_ensayo, ensayo, metodo_ensayo, unidad FROM control_procedimientos WHERE tipo_ensayo = ? AND matriz = ?");
    if ($stmt === false) {
        echo json_encode(['error' => 'Error en la preparación de la consulta: ' . $conexion->error]);
        exit;
    }
    
    $stmt->bind_param("ss", $tipoEnsayo, $tipoMatriz);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $data = [];
    while ($row = $resultado->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);

    $stmt->close();
} else {
    echo json_encode(['error' => 'Faltan parámetros requeridos']);
}
?>
