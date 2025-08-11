<?php
include("../conexion/conexion_bdcotizacion_lot.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres             = $_POST['nombre'] ?? '';
    $apellidos           = $_POST['apellidos'] ?? '';
    $ruc_dni             = $_POST['numeroDocumento'] ?? '';
    $razon_social        = $_POST['razonSocial'] ?? '';
    $direccion_actual    = $_POST['direccion'] ?? '';
    $celular_actual      = $_POST['celular'] ?? '';
    $email_actual        = $_POST['email'] ?? '';
    $persona_responsable = $_POST['personaResponsable'] ?? '';
    $tipo_documento      = $_POST['tipoDocumento'] ?? '';

    if (
        empty($nombres) || empty($ruc_dni) ||
        empty($direccion_actual) || empty($celular_actual) || empty($email_actual) ||
        ($tipo_documento === 'RUC' && empty($razon_social))
    ) {
        echo "Por favor completa todos los campos obligatorios del cliente.";
        exit;
    }

    $sqlCliente = "INSERT INTO cliente 
        (nombres, apellidos, ruc_dni, razon_social, direccion_actual, celular_actual, email_actual, persona_responsable)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtCliente = $conexion->prepare($sqlCliente);
    if (!$stmtCliente) {
        die("Error en prepare cliente: " . $conexion->error);
    }
    $stmtCliente->bind_param("ssssssss", $nombres, $apellidos, $ruc_dni, $razon_social, $direccion_actual, $celular_actual, $email_actual, $persona_responsable);
    
    if (!$stmtCliente->execute()) {
        echo "Error al guardar cliente: " . $stmtCliente->error;
        exit;
    }
    
    $idCliente = $stmtCliente->insert_id;
    $stmtCliente->close();

    $tipo_ensayo_arr       = $_POST['tipoEnsayo'] ?? [];
    $tipo_matriz_arr       = $_POST['tipoMatriz'] ?? [];
    $nombre_ensayo_arr     = $_POST['nombreEnsayo'] ?? [];
    $metodo_ensayo_arr     = $_POST['metodoEnsayo'] ?? [];
    $unidad_ensayo_arr     = $_POST['unidadEnsayo'] ?? [];
    $cantidad_muestras_arr = $_POST['cantidadMuestras'] ?? [];
    $modalidad_arr         = $_POST['modalidad'] ?? [];

    $sqlServicio = "INSERT INTO servicios 
        (id_cliente, tipo_ensayo, tipo_matriz, nombre_ensayo, metodo_ensayo, unidad_ensayo, cantidad_muestras, modalidad)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtServicio = $conexion->prepare($sqlServicio);

    if (!$stmtServicio) {
        echo "Error preparando servicios: " . $conexion->error;
        exit;
    }

    for ($i = 0; $i < count($tipo_ensayo_arr); $i++) {
        $tipo_ensayo       = $tipo_ensayo_arr[$i] ?? '';
        $tipo_matriz       = $tipo_matriz_arr[$i] ?? '';
        $nombre_ensayo     = $nombre_ensayo_arr[$i] ?? '';
        $metodo_ensayo     = $metodo_ensayo_arr[$i] ?? '';
        $unidad_ensayo     = $unidad_ensayo_arr[$i] ?? '';
        $cantidad_muestras = intval($cantidad_muestras_arr[$i] ?? 0);
        $modalidad         = $modalidad_arr[$i] ?? '';

        $stmtServicio->bind_param("isssssis", $idCliente, $tipo_ensayo, $tipo_matriz, $nombre_ensayo, $metodo_ensayo, $unidad_ensayo, $cantidad_muestras, $modalidad);

        if (!$stmtServicio->execute()) {
            echo "Error al guardar servicio " . ($i + 1) . ": " . $stmtServicio->error . "<br>";
        }
    }

    $stmtServicio->close();

    // Mostrar modal integrado con HTML y CSS ya incluidos
    echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
    <link rel="stylesheet" href="../../css/styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta http-equiv="refresh" content="4;url=../laboratorio/laboratorio.php" />
</head>
<body>
    <!-- Modal de éxito -->
    <div class="modal-overlay active" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">¡Enhorabuena!</h2>
                <button class="modal-close" id="modalClose" onclick="cerrarModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="success-checkmark">
                    <div class="check-icon">
                        <span class="icon-line line-tip"></span>
                        <span class="icon-line line-long"></span>
                        <div class="icon-circle"></div>
                        <div class="icon-fix"></div>
                    </div>
                </div>
                <p>Estimado cliente, su respuesta ha sido registrada satisfactoriamente. LOT Internacional agradece su confianza.</p>
            </div>
        </div>
    </div>

    <script>
        function cerrarModal() {
            window.location.href = "../laboratorio/laboratorio.php";
        }

        // Mostrar automáticamente el modal (por si acaso)
        document.getElementById("modalOverlay").classList.add("active");
    </script>
</body>
</html>
HTML;

    exit;
}
?>
