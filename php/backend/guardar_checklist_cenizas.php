<?php
include("../conexion/conexion_bdcotizacion_lot.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = $_POST['id_encargado'] ?? [];
    $si = $_POST['si_o_no'] ?? [];
    $no = $_POST['no'] ?? [];
    $revision = $_POST['revision_encargado'] ?? [];
    $comentarios = $_POST['comentario'] ?? [];

       // Aquí va tu guardado (comenta este bloque mientras depuras si quieres)
    foreach ($ids as $paso => $id_encargado) {
        $valor_si = isset($si[$paso]) ? 'SI' : (isset($no[$paso]) ? 'NO' : '');
        $revision_check = isset($revision[$paso]) ? 1 : 0;
        $comentario = $comentarios[$paso] ?? '';

        $sql = "UPDATE control_encargado SET 
                    si_o_no = ?, 
                    revision_encargado = ?, 
                    comentario = ?
                WHERE id_encargado = ?";
        
        $stmt = $conexion->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sisi", $valor_si, $revision_check, $comentario, $id_encargado);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: ../checkmetodo/guardar_checklist_cenizas.php");
    $conexion->close();
    exit;
} else {
    echo "Acceso no permitido.";
}
?>
