<?php
include("../conexion/conexion_bdcotizacion_lot.php");

header('Content-Type: application/json');

if (!empty($_GET['ruc_dni'])) {
    $ruc_dni = $_GET['ruc_dni'];
    $id_servicio_filtro = isset($_GET['id_servicio']) ? (int)$_GET['id_servicio'] : 0;

    // Obtener cliente (sin cambios, estaba bien)
    $sqlCliente = "SELECT id_cliente, nombres, apellidos, ruc_dni, email_actual, celular_actual AS telefono, direccion_actual AS direccion, persona_responsable AS persona_contacto
                   FROM cliente WHERE ruc_dni = ?";
    $stmtCliente = $conexion->prepare($sqlCliente);
    if (!$stmtCliente) {
        echo json_encode(['error' => 'Error en prepare cliente: ' . $conexion->error]);
        exit;
    }
    $stmtCliente->bind_param("s", $ruc_dni);
    $stmtCliente->execute();
    $resultCliente = $stmtCliente->get_result();

    if ($clienteData = $resultCliente->fetch_assoc()) {
        $cliente_id = $clienteData['id_cliente'];

        // --- INICIO DE LA CORRECCIÓN ---
        if ($id_servicio_filtro > 0) {
            // Esta consulta ya estaba bien
            $sqlServicios = "SELECT id_servicio, nombre_ensayo, cantidad_muestras, metodo_ensayo, unidad_ensayo, modalidad, tipo_ensayo, tipo_matriz
                             FROM servicios WHERE id_cliente = ? AND id_servicio = ?";
            $stmtServicios = $conexion->prepare($sqlServicios);
            $stmtServicios->bind_param("ii", $cliente_id, $id_servicio_filtro);
        } else {
            // ¡AQUÍ ESTÁ LA CORRECCIÓN! Añadimos 'id_servicio' a la lista de columnas.
            $sqlServicios = "SELECT id_servicio, nombre_ensayo, cantidad_muestras, metodo_ensayo, unidad_ensayo, modalidad, tipo_ensayo, tipo_matriz
                             FROM servicios WHERE id_cliente = ?";
            $stmtServicios = $conexion->prepare($sqlServicios);
            $stmtServicios->bind_param("i", $cliente_id);
        }
        // --- FIN DE LA CORRECCIÓN ---

        if (!$stmtServicios) {
            echo json_encode(['error' => 'Error en prepare servicios: ' . $conexion->error]);
            exit;
        }

        $stmtServicios->execute();
        $resultServicios = $stmtServicios->get_result();

        $servicios = [];
        while ($row = $resultServicios->fetch_assoc()) {
            $servicios[] = $row;
        }

        echo json_encode([
            'cliente' => $clienteData,
            'servicios' => $servicios
        ]);
    } else {
        echo json_encode(['error' => 'Cliente no encontrado']);
    }
} else {
    echo json_encode(['error' => 'No se proporcionó RUC/DNI']);
}
?>