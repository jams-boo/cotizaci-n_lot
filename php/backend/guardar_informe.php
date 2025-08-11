<?php
require_once("../conexion/conexion_bdcotizacion_lot.php");

header('Content-Type: application/json');

$conexion->begin_transaction();

try {
    // --- PASO 1: Recibir datos ---
    $id_cliente = (int)($_POST['id_cliente'] ?? 0);
    $control_encargado = $_POST['control_encargado'] ?? null;
    $fecha = date('Y-m-d');

    // Nuevos campos
    $periodo_custodia = $_POST['periodo_custodia'] ?? null;
    $condicion_pago = $_POST['condicion_pago'] ?? null;
    $cuentas_bancarias = $_POST['cuentas_bancarias'] ?? null;

    // Datos globales de detalle
    $declaracion_conformidad = (isset($_POST['declaracion_conf']) && strtoupper($_POST['declaracion_conf']) === 'SI') ? 'Si' : 'No';
    $regla_decision_riesgo = (isset($_POST['riesgo_nivel']) && strtoupper($_POST['riesgo_nivel']) === 'SI') ? 'Si' : 'No';
    $nota_cliente = (isset($_POST['renuncia_simbolo']) && strtoupper($_POST['renuncia_simbolo']) === 'SI') ? 'Si' : 'No';

    if (!isset($_POST['detalles_informe'])) {
        throw new Exception("No se recibieron los detalles de los servicios.");
    }

    $detalles_servicios = json_decode($_POST['detalles_informe'], true);

    if ($id_cliente <= 0) {
        throw new Exception("Falta el ID del cliente.");
    }
    if (empty($detalles_servicios)) {
        throw new Exception("La lista de servicios está vacía.");
    }

    // --- PASO 2: Insertar informe principal ---
    $codigo_informe = 'INF-' . time();
    $sqlInforme = "INSERT INTO informe (codigo_informe, id_cliente, control_encargado, fecha) VALUES (?, ?, ?, ?)";
    $stmtInforme = $conexion->prepare($sqlInforme);
    if (!$stmtInforme) {
        throw new Exception('Error al preparar la consulta del informe: ' . $conexion->error);
    }
    $stmtInforme->bind_param("siss", $codigo_informe, $id_cliente, $control_encargado, $fecha);
    if (!$stmtInforme->execute()) {
        throw new Exception('Error al guardar el informe principal: ' . $stmtInforme->error);
    }
    $id_informe_nuevo = $conexion->insert_id;
    $stmtInforme->close();

    // --- PASO 3: Insertar detalles ---
    $sqlDetalle = "INSERT INTO detalle_informe (
        id_informe, id_servicios, declaracion_conformidad, regla_decision_riesgo, nota_cliente,
        precio_unitario, precio_total, total,
        periodo_custodia, condicion_pago, cuentas_bancarias
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtDetalle = $conexion->prepare($sqlDetalle);
    if (!$stmtDetalle) {
        throw new Exception('Error al preparar la consulta de detalles: ' . $conexion->error);
    }

    foreach ($detalles_servicios as $servicio) {
        $stmtDetalle->bind_param(
            "iisssdddsss",
            $id_informe_nuevo,
            $servicio['id_servicio'],
            $declaracion_conformidad,
            $regla_decision_riesgo,
            $nota_cliente,
            $servicio['precio_unitario'],
            $servicio['precio_total'],
            $servicio['precio_total'],
            $periodo_custodia,
            $condicion_pago,
            $cuentas_bancarias
        );

        if (!$stmtDetalle->execute()) {
            throw new Exception('Error al guardar el detalle para el servicio ID ' . $servicio['id_servicio'] . ': ' . $stmtDetalle->error);
        }
    }
    $stmtDetalle->close();

    // --- PASO 4: Confirmar ---
    $conexion->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Informe y ' . count($detalles_servicios) . ' detalles guardados correctamente.',
        'id_informe' => $id_informe_nuevo,
        'codigo_informe' => $codigo_informe
    ]);

} catch (Exception $e) {
    $conexion->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conexion->close();
