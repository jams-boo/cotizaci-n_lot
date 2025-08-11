<?php
// Conexión
include("../conexion/conexion_bdcotizacion_lot.php");

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Método a mostrar (puedes usar $_GET o $_POST si es dinámico)
$nombre_metodo = "Dureza del Agua"; // <- AJUSTA ESTO si viene de un formulario o parámetro

// Consulta filtrando solo los pasos del método seleccionado
$sql = "SELECT * FROM control_encargado WHERE nombre_metodo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $nombre_metodo);
$stmt->execute();
$resultado = $stmt->get_result();

// Consulta a la tabla formula para obtener la imagen relacionada
$sql_formula = "SELECT * FROM formula WHERE nombre_formula = ?";
$stmt_formula = $conexion->prepare($sql_formula);
$stmt_formula->bind_param("s", $nombre_metodo);
$stmt_formula->execute();
$result_formula = $stmt_formula->get_result();

// Imagen de fórmula
$imagen_formula = null;
if ($result_formula && $row_formula = $result_formula->fetch_assoc()) {
    $imagen_formula = $row_formula['imagen'];
}

// Cerrar prepared statements
$stmt->close();
$stmt_formula->close();

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checklist</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../../css/styles.css" />
    
    <link rel="stylesheet" href="../../css/checkmetodo.css">

</head>

<body>
    <!-- Encabezado (opcional) -->
<header>
        <nav class="navbar">
            <div class="logo"><i class="fas fa-flask"></i>Sistema de Laboratorio</div>
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="nav" id="nav-menu">
                <li><a href="http://localhost/RQLABORATORIOFORMULARIO/index.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="../laboratorio/laboratorio.php"><i class="fas fa-file-invoice-dollar"></i> Cotización</a></li>
                <li>
                    <a href="#" onclick="toggleSubmenu()"><i class="fas fa-tasks"></i> Checklist <i class="fas fa-caret-down"></i></a>
                    <ul id="submenuChecklist" class="submenu" style="display:none; list-style: none; padding-left: 20px;">
                        <li><a href="../checkmetodo/Cenizas_Pescado.php">Cenizas de Harina de Pescado</a></li>
                        <li><a href="../checkmetodo/Dureza_Agua.php">Dureza del Agua</a></li>
                    </ul>
                </li> 
                <li><a href="../informe/informe.php"><i class="fas fa-file-alt"></i> Informe</a></li>
            </ul>
        </nav>
    </header>


    
    <!-- Contenido principal -->
    <main id="checklistSection">
        
        <h1><?php echo htmlspecialchars($nombre_metodo); ?></h1>
        <form id="checklistForm" action="../backend/guardar_checklist.php" method="POST">
                <!-- Tabla Checklist generada dinámicamente -->
                <table class="checklist-table" id="checklistTable">
                    <thead>
                        <tr>
                            
                            <th colspan="3">PROCEDIMIENTO DE MÉTODOS</th>
                            <th colspan="3">REVISIÓN DE JEFE DE LABORATORIO</th>
                        </tr>
                        <tr>
                        
                            <th>PASO</th>
                            <th>SI</th>
                            <th>NO</th>
                            <th>CHECK</th>
                            <th>COMENTARIO</th>
                            <th>FORMULA</th>
                        </tr>
                    </thead>
                    <tbody id="checklistBody">
                        <?php
                        if ($resultado->num_rows > 0) {
                            $paso = 0;
                            while ($fila = $resultado->fetch_assoc()) {
                                $id_encargado = $fila['id_encargado'];
                                echo "<tr>";

                                

                                // PASO + input hidden con id_encargado
                                echo "<td data-label='PASO'>
                                        <strong>PASO " . ($paso + 1) . ".</strong> " . htmlspecialchars($fila['procedimiento_metodo']) . "
                                        <input type='hidden' name='id_encargado[$paso]' value='" . $id_encargado . "'>
                                        <input type='hidden' class='id_encargado_visible' value='" . $id_encargado . "'>
                                    </td>";

                                // SI
                                echo "<td data-label='SI'>
                                        <label class='checkbox-container'>
                                            <input type='checkbox' name='si_o_no[$paso]' value='SI' class='si-checkbox' " . ($fila['si_o_no'] === 'SI' ? 'checked' : '') . ">
                                            <span class='custom-checkbox'></span>
                                        </label>
                                    </td>";

                                // NO
                                echo "<td data-label='NO'>
                                        <label class='checkbox-container'>
                                            <input type='checkbox' name='no[$paso]' value='NO' class='no-checkbox' " . ($fila['si_o_no'] === 'NO' ? 'checked' : '') . ">
                                            <span class='custom-checkbox'></span>
                                        </label>
                                    </td>";

                                // CHECK
                                echo "<td data-label='CHECK'>
                                        <label class='checkbox-container'>
                                            <input type='checkbox' name='revision_encargado[$paso]' value='1' class='check-field' " . ($fila['revision_encargado'] ? 'checked' : '') . ">
                                            <span class='custom-checkbox'></span>
                                        </label>
                                    </td>";

                                // COMENTARIO
                                echo "<td data-label='COMENTARIO'>
                                        <textarea name='comentario[$paso]' rows='2'>" . htmlspecialchars($fila['comentario']) . "</textarea>
                                    </td>";

                                // FORMULA
                                echo "<td data-label='FORMULA'>";
                                if ($imagen_formula) {
                                    echo "<img src='" . htmlspecialchars($imagen_formula) . "' alt='Fórmula' style='max-width:200px; max-height:200px;' />";
                                } else {
                                    echo "Sin imagen";
                                }
                                echo "</td>";

                                echo "</tr>";
                                $paso++;
                            }
                        } else {
                            echo "<tr><td colspan='7'>No hay datos disponibles.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>


                    <!-- Botones -->
                    <div style="text-align: center; margin-top: 15px;">

                        <!-- Guardar (envía formulario) -->
                        <button type="submit" class="btn-primary" id="guardarChecklistBtn">
                            <i class="fas fa-save"></i> Finalizar y Guardar Checklist
                        </button>
                    </div>

                    <div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; justify-content:center; align-items:center; flex-direction:column;">
                        <div class="spinner" style="border: 6px solid #f3f3f3; border-top: 6px solid #3498db; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite;"></div>
                        <p style="margin-top: 15px; font-weight: bold; font-size: 16px;">Guardando...</p>
                    </div>

                </form>



       
    </main>

    <!-- Sección Resumen (inicialmente oculta) -->
    <section id="summarySection">
        <h2>Resumen del Checklist</h2>
        <p><strong>Procedimiento:</strong> Cenizas en Harina de Pescado</p>
        <div id="summaryContent">
            <!-- Se inyectará el resumen de cada paso -->
        </div>
        <div style="text-align: center; margin-top: 1rem;">
            <button class="btn-primary" onclick="window.location.reload();">
                <i class="fas fa-undo"></i> Reiniciar Checklist
            </button>
        </div>
    </section>

    <!-- Script para agregar/eliminar filas, bloquear SI/NO y mostrar resumen -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checklistBody = document.getElementById('checklistBody');

            function addCheckboxLogic(row) {
                const siCheckbox = row.querySelector('.si-checkbox');
                const noCheckbox = row.querySelector('.no-checkbox');
                const checkField = row.querySelector('.check-field');

                // SI y NO son excluyentes
                if (siCheckbox && noCheckbox) {
                    siCheckbox.addEventListener('change', () => {
                        if (siCheckbox.checked) noCheckbox.checked = false;
                    });
                    noCheckbox.addEventListener('change', () => {
                        if (noCheckbox.checked) siCheckbox.checked = false;
                    });
                }

                // CHECK se bloquea visualmente, pero no se desactiva para que se envíe
                if (checkField && checkField.checked) {
                    checkField.setAttribute('readonly', true);
                    checkField.style.pointerEvents = 'none';
                    checkField.style.opacity = '0.6';
                    checkField.title = 'Este campo ya está marcado y no puede modificarse';
                }
            }

            function aplicarVerMas(row) {
                const pasoCell = row.querySelector('td[data-label="PASO"]');
                if (!pasoCell) return;

                const strong = pasoCell.querySelector('strong');
                const hiddenInputs = pasoCell.querySelectorAll('input[type="hidden"]');
                const rawText = pasoCell.innerText.replace(strong?.innerText || '', '').trim();

                const maxLength = 150;
                if (rawText.length <= maxLength) return;

                const visibleText = rawText.substring(0, maxLength) + '...';

                const spanShort = document.createElement('span');
                const spanFull = document.createElement('span');
                const toggleBtn = document.createElement('button');

                spanShort.textContent = visibleText;
                spanFull.textContent = rawText;
                spanFull.style.display = 'none';

                toggleBtn.textContent = ' Ver más';
                toggleBtn.type = 'button';
                toggleBtn.style.border = 'none';
                toggleBtn.style.background = 'none';
                toggleBtn.style.color = 'blue';
                toggleBtn.style.cursor = 'pointer';
                toggleBtn.style.paddingLeft = '5px';

                toggleBtn.addEventListener('click', () => {
                    const expanded = spanFull.style.display === 'inline';
                    spanFull.style.display = expanded ? 'none' : 'inline';
                    spanShort.style.display = expanded ? 'inline' : 'none';
                    toggleBtn.textContent = expanded ? ' Ver más' : ' Ver menos';
                });

                // Limpiar contenido de la celda y volver a construir
                pasoCell.innerHTML = '';
                if (strong) pasoCell.appendChild(strong);
                pasoCell.appendChild(spanShort);
                pasoCell.appendChild(spanFull);
                pasoCell.appendChild(toggleBtn);
                hiddenInputs.forEach(input => pasoCell.appendChild(input));
            }

            // Aplicar lógica a cada fila cargada
            checklistBody.querySelectorAll('tr').forEach(row => {
                addCheckboxLogic(row);
                aplicarVerMas(row);
            });

            // (Opcional) Imprimir los datos que se van a enviar para depurar
            document.getElementById('checklistForm').addEventListener('submit', (e) => {
                const formData = new FormData(e.target);
                console.log('📦 Datos del formulario enviados:');
                for (let [key, value] of formData.entries()) {
                    console.log(`${key} = ${value}`);
                }
            });
        });
    </script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('checklistForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        form.addEventListener('submit', function () {
            loadingOverlay.style.display = 'flex';
        });
    });
</script>

<!-- JS -->
<script>
    function toggleSubmenu() {
        const submenu = document.getElementById('submenuChecklist');
        submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
    }
</script>






</body>

</html>
