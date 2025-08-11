<?php
    // Conexión
    include("../conexion/conexion_bdcotizacion_lot.php");

    // Verificar conexión
    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }

    $sql = "SELECT nombres, apellidos, ruc_dni, email_actual FROM cliente";
    $result = $conexion->query($sql);

    if (!$result) {
        die("Error en la consulta: " . $conexion->error);
    }



?>
<?php
    // Solo para la primera carga de la página
    $dni = $_GET['dni'] ?? null;
    $anio = date("Y");
    $mes = date("m");
    $numero = str_pad(rand(1, 9999), 4, "0", STR_PAD_LEFT);
    $codigo = "$numero-$anio-$mes-LOT";
?>
<?php
    include("../conexion/conexion_bdcotizacion_lot.php");

    // Consulta inicial para mostrar todos
    $sql_lista = "SELECT nombres, apellidos, ruc_dni, email_actual FROM cliente";
    $result_lista = $conexion->query($sql_lista);

    // Fecha actual
    $fecha_actual = date('d/m/Y');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulario de Servicio de Laboratorio</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <link rel="stylesheet" href="../../css/styles.css" />
  <link rel="stylesheet" href="../../css/informe.css" />

</head>
<body>

  <!-- 🔒 No se toca -->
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


  <!-- 📦 Contenedor principal -->
  <main class="container">


    <!-- cliente.php -->
    <div id="cliente-container">
        <h2 id="cliente-title">Listado de Clientes</h2>

        <input type="text" id="cliente-search" placeholder="Buscar cliente por nombre o documento..." />

        <table id="cliente-table" border="1" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>DNI/RUC</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="cliente-table-body">
                <?php if ($result_lista && $result_lista->num_rows > 0): ?>
                    <?php while ($row = $result_lista->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nombres']) ?></td>
                            <td><?= htmlspecialchars($row['apellidos']) ?></td>
                            <td><?= htmlspecialchars($row['ruc_dni']) ?></td>
                            <td><?= htmlspecialchars($row['email_actual']) ?></td>
                            <td>
                                <button onclick="verInforme('<?= htmlspecialchars($row['ruc_dni']) ?>')" class="btn-info">Ver Informe</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No hay clientes registrados</td></tr>
                <?php endif; ?>
            </tbody>




        </table>

    </div>

    <!-- Informe del Cliente (oculto por defecto) -->
    <div id="informeContainer" style="display: none; padding: 20px; margin-top: 40px; border: 1px solid #ccc; border-radius: 8px; background-color: #fff;">

        <div id="contenidoParaPDF"> 
            
            <form id="informeForm">

                
                <!-- El input oculto para id_cliente en el formulario -->
                <input type="hidden" name="id_cliente" id="id_cliente_input" value="">

                <input type="hidden" name="id_service" id="id_service_input" value="">


                    <div id="inputsOcultos" style="display: none;"></div>


               <!-- 📄 Título -->
                <div id="codigo-container" style="padding: 10px 20px; border-radius: 5px; margin: 30px auto 20px; display: table; text-align: center;">
                    <h2 id="codigo-texto" style="margin: 0; white-space: nowrap; text-align: center;">
                        COTIZACIÓN N° <?php echo $codigo; ?>
                    </h2>
                </div>


                <!-- 🔹 Fila 1: Fecha y Teléfono -->
                <div style="display: flex; align-items: start; margin-bottom: 10px;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td style="padding: 6px; width: 300px;"><strong>Fecha:</strong></td>
                            <td id="fechaCliente" style="padding: 6px;"><?= $fecha_actual ?></td>
                        </tr>
                    </table>

                    <table style="border-collapse: collapse; margin-left: 400px;">
                        <tr>
                            <td style="padding: 6px; width: 98px;"><strong>Telf/cel:</strong></td>
                            <td id="telefonoCliente" style="padding: 6px;"></td>
                        </tr>
                    </table>
                </div>

                <!-- 🔹 Fila 2: Persona Natural/Jurídica y Email -->
                <div style="display: flex; align-items: start; margin-bottom: 10px;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td style="padding: 6px;"><strong>Persona Natural o Persona Jurídica:</strong></td>
                            <td id="nombreCliente" style="padding: 6px;"></td>
                        </tr>
                    </table>

                    <table style="border-collapse: collapse; margin-left: 280px;">
                        <tr>
                            <td style="padding: 6px; width: 100px;"><strong>E-mail:</strong></td>
                            <td id="emailCliente" style="padding: 2px;"></td>
                        </tr>
                    </table>
                </div>

                <!-- 🔹 Fila 3: Persona de contacto (ocupa todo el ancho) -->
                <div style="margin-bottom: 10px;">
                    <table style="border-collapse: collapse; width: 100%;">
                        <tr>
                            <td style="padding: 6px; width: 289px;"><strong>Persona de Contacto:</strong></td>
                            <td id="contactoCliente" style="padding: 6px;"></td>
                        </tr>
                    </table>
                </div>

                <!-- 🔹 Fila 4: Dirección y RUC/DNI -->
                <div style="display: flex; align-items: start; margin-bottom: 10px;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td style="padding: 6px; width: 289px;"><strong>Dirección:</strong></td>
                            <td id="direccionCliente" style="padding: 6px;"></td>
                        </tr>
                    </table>

                    <table style="border-collapse: collapse; margin-left: 415px;">
                        <tr>
                            <td style="padding: 6px;"><strong>RUC o DNI:</strong></td>
                            <td id="rucCliente" style="padding: 6px;"></td>
                        </tr>
                    </table>
                </div>


                <!-- 📄 Resultados o informe (ejemplo estático por ahora) -->  
                <table id="tablaServicios" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 12px;">

                    <?php if (!empty($servicios) && count($servicios) > 0): ?>

                        <?php
                        // Agrupar los servicios por tipo de ensayo y matriz
                        $grupos = [];
                        foreach ($servicios as $servicio) {
                            $key = $servicio['tipo_ensayo'] . '|' . $servicio['tipo_matriz'];
                            if (!isset($grupos[$key])) {
                                $grupos[$key] = [
                                    'tipo_ensayo' => $servicio['tipo_ensayo'],
                                    'tipo_matriz' => $servicio['tipo_matriz'],
                                    'servicios' => []
                                ];
                            }
                            $grupos[$key]['servicios'][] = $servicio;
                        }

                        // Variable para el gran total de toda la tabla
                        $granTotal = 0;
                        ?>

                        <tbody>
                            <?php foreach ($grupos as $grupo): ?>
                                <!-- Encabezados de Grupo -->
                                <tr>
                                    <th colspan="2" style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE ENSAYO</th>
                                    <th colspan="5" style="border: 1px solid #000; text-align: center; font-weight: normal; padding: 5px;"><?= htmlspecialchars($grupo['tipo_ensayo']) ?></th>
                                </tr>
                                <tr>
                                    <th colspan="2" style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE MATRIZ</th>
                                    <th colspan="5" style="border: 1px solid #000; text-align: center; font-weight: normal; padding: 5px;"><?= htmlspecialchars($grupo['tipo_matriz']) ?></th>
                                </tr>

                                <!-- Encabezados de Columnas -->
                                <tr>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">ENSAYOS</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">Nº Muestra</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">METODO DE ENSAYO</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">UNIDAD</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">MODALIDAD</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">PRECIO UNITARIO</th>
                                    <th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">PRECIO TOTAL</th>
                                </tr>

                                <!-- Filas de Servicios para este grupo -->
                                <?php foreach ($grupo['servicios'] as $servicio): ?>
                                    <?php $granTotal += $servicio['precio_total'] ?? 0; ?>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 3px 6px;"><?= htmlspecialchars($servicio['nombre_ensayo']) ?></td>
                                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?= intval($servicio['cantidad_muestras']) ?></td>
                                        <td style="border: 1px solid #000; padding: 3px 6px;"><?= htmlspecialchars($servicio['metodo_ensayo']) ?></td>
                                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?= htmlspecialchars($servicio['unidad_ensayo']) ?></td>
                                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?= htmlspecialchars($servicio['modalidad']) ?></td>
                                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">
                                            <?= isset($servicio['precio_unitario']) ? number_format($servicio['precio_unitario'], 2) : '' ?>
                                        </td>
                                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">
                                            <?= isset($servicio['precio_total']) ? number_format($servicio['precio_total'], 2) : '' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>

                        <tfoot>
                            <!-- Fila Final Combinada -->
                            <tr>
                                <td colspan="5" style="border: 1px solid #000; font-weight: bold; padding: 5px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span>Los costos incluyen IGV</span>
                                        <span>TOTAL S/:</span>
                                    </div>
                                </td>
                                <td style="border: none;">
                                    <!-- Columna ignorada para el espacio en blanco -->
                                </td>
                                <td style="border: 1px solid #000; text-align: right; font-weight: bold; padding: 3px 6px;">
                                    <?= number_format($granTotal, 2) ?>
                                </td>
                            </tr>
                        </tfoot>

                    <?php else: ?>
                        <tbody>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 10px;">No hay servicios para este cliente</td>
                            </tr>
                        </tbody>
                    <?php endif; ?>

                </table>
                    
                
                <!-- Bloque de notas (igual que tenías) -->
                <div style="margin-top: 15px; font-size: 14px; line-height: 1.5;">
                    <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="font-weight: bold;">Periodo de custodia :</td>
                        <td>
                            Dirimentes 3 meses | No perecibles 1 mes | Perecibles 24 horas
                            <select id="periodo_custodia" name="periodo_custodia" style="font-size: 14px; font-weight: bold; border: none; background: transparent; color: #000; outline: none; cursor: pointer; margin-left: 6px;">
                                <option disabled selected>Selecciona opción</option>
                                <option>Dirimentes 3 meses</option>
                                <option>No perecibles 1 mes</option>
                                <option>Perecibles 24 horas</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Condición de pago:</td>
                        <td>
                            50 % adelantado / Al Contado / Crédito 15 Días
                            <select id="condicion_pago" name="condicion_pago" style="font-size: 14px; font-weight: bold; border: none; background: transparent; color: #000; outline: none; cursor: pointer; margin-left: 6px;">
                                <option disabled selected>Selecciona opción</option>
                                <option>50 % adelantado</option>
                                <option>Al Contado</option>
                                <option>Crédito 15 Días</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Cuentas Bancarias:</td>
                        <td id="cuentas_bancarias" style="font-weight: normal;">
                            BCP N° 305-8750141-0-69 CCI N° 00230500875014106917
                        </td>
                    </tr>

                    </table>

                </div>



                <table class="tabla" style="margin-top:6px; width:100%;">
                    <colgroup>
                        <col style="width:310px;">
                        <col style="width:70px;">
                        <col style="width:70px;">
                        <col style="width:160px;">
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <tbody>
                        <!-- Fila 1: Declaración de conformidad + Norma de referencia -->
                        <tr>
                            <td class="nowrap t-bold">Requiere Declaración de conformidad: (Opc)</td>
                            <td class="t-center">
                                <label class="radio-wrap">
                                    <input type="radio" name="declaracion_conf" value="SI">
                                    <span>SI</span>
                                </label>
                            </td>
                            <td class="t-center">
                                <label class="radio-wrap">
                                    <input type="radio" name="declaracion_conf" value="NO" checked>
                                    <span>NO</span>
                                </label>
                            </td>
                            <td class="nowrap t-bold">Norma de referencia:</td>
                            <td><input class="celda-input" name="norma_ref_1" type="text"></td>
                            <td><input class="celda-input" name="norma_ref_2" type="text"></td>
                            <td><input class="celda-input" name="norma_ref_3" type="text"></td>
                        </tr>

                        <!-- Fila 2: Regla de decisión y nivel de riesgo -->
                        <tr>
                            <td class="nowrap t-bold">Regla de decisión y nivel de riesgo :</td>
                            <td class="t-center">
                                <label class="radio-wrap">
                                    <input type="radio" name="riesgo_nivel" value="SI">
                                    <span>SI</span>
                                </label>
                            </td>
                            <td class="t-center">
                                <label class="radio-wrap">
                                    <input type="radio" name="riesgo_nivel" value="NO" checked>
                                    <span>NO</span>
                                </label>
                            </td>
                            <!-- Celdas vacías para mantener la estructura de columnas -->
                            <td class="sin-borde"></td>
                            <td class="sin-borde"></td>
                            <td class="sin-borde"></td>
                            <td class="sin-borde"></td>
                        </tr>

                        <!-- Fila 3: Contenido de la segunda tabla (Opiniones, Renuncia, etc.) -->
                        <tr>
                            <!-- Celda de texto que ocupa 2 filas y 5 columnas -->
                            <td style="line-height:1.35; padding:4px 6px;" rowspan="2" colspan="5">
                                <div><span class="t-bold">Requiere:</span></div>
                                <div>Opiniones, Interpretaciones, sugerencia o recomendatación de los resultados</div>
                                <div><span class="t-bold">Nota consultar al cliente:</span></div>
                                <div><span class="t-bold">RENUNCIA</span> al Símbolo de Acreditación en el informe de Ensayo, en caso Respuesta <span class="t-bold">SI</span>, JUSTIFICAR</div>
                                <div><span style="color:#184C78;">Justificar con texto.</span></div>
                            </td>
                            <!-- Opciones SI/NO para "Renuncia Símbolo" -->
                            <td style="text-align: center;">
                                <label class="radio-wrap">
                                    <input type="radio" name="renuncia_simbolo" value="SI">
                                    <span>SI</span>
                                </label>
                            </td>
                            <td style="text-align: center;">
                                <label class="radio-wrap">
                                    <input type="radio" name="renuncia_simbolo" value="NO" checked>
                                    <span>NO</span>
                                </label>
                            </td>
                        </tr>
                        <!-- Fila 4: Segunda fila de opciones SI/NO -->
                        <tr>
                            <!-- La primera celda de la fila anterior ya ocupa este espacio con rowspan="2" -->
                            <!-- Opciones SI/NO para "Justificar texto" -->
                            <td style="text-align: center;">
                                <label class="radio-wrap">
                                    <input type="radio" name="justificar_texto" value="SI">
                                    <span>SI</span>
                                </label>
                            </td>
                            <td style="text-align: center;">
                                <label class="radio-wrap">
                                    <input type="radio" name="justificar_texto" value="NO" checked>
                                    <span>NO</span>
                                </label>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tira de notas y firmas (igual que antes) -->
                <div style="margin-top:8px; font: bold 12px Arial, sans-serif;">
                En caso usted renuncie al símbolo, el Informe de Ensayo será emitido sin el símbolo de acreditación,
                no encontrándose dentro del marco de la acreditación otorgada por INACAL - D.
                </div>

                <div style="margin-top:6px; font: 12px Arial, sans-serif;">
                <span class="t-bold">Período de validez de Cotización:</span> 30 días, 20 días, 10 días. (Texto)
                </div>

                <div style="margin-top:10px; font: 12px Arial, sans-serif;">
                Toda Información del cliente obtenida o creada durante la realización de las actividades de laboratorio se considera
                <span class="t-bold">CONFIDENCIAL (Texto)</span>
                </div>

                <div style="margin-top:22px; font: 12px Arial, sans-serif; text-align:center;">
                Atentamente<br><br>
                <div style="display:inline-block; border-top:1px solid #000; padding-top:4px; min-width:260px;">
                    Jefe de Laboratorio.
                </div>
                </div>



                <div class="acceptance-container-wrapper">
                    <table class="acceptance-table">
                        <colgroup>
                            <!-- Define el ancho relativo de cada columna para mantener la proporción -->
                            <col style="width: 15%;">
                            <col style="width: 28%;">
                            <col style="width: 8%;">
                            <col style="width: 15%;">
                            <col style="width: 34%;">
                        </colgroup>
                        <tbody>
                            <!-- Fila 1: Título -->
                            <tr>
                                <td colspan="5" class="title-cell">ACEPTACIÓN DEL SERVICIO</td>
                            </tr>
                            <!-- Fila 2: Subtítulo/Instrucción -->
                            <tr>
                                <td colspan="5" class="subtitle-cell">
                                    Al enviar la Orden de Servicio/Compra (CÓDIGO DE LA COTIZACIÓN) o firmar la cotización, se considerará que fue aceptada, por lo tanto se convertirá en Contrato
                                </td>
                            </tr>
                            <!-- Fila 3: Orden de S/C y Firma -->
                            <tr>
                                <td class="label-cell">Orden de S/C</td>
                                <td class="input-cell-bordered">N° CODIGO</td>
                                <td class="label-cell" style="text-align: right;">Firma:</td>
                                <td colspan="2" class="line-cell"></td>
                            </tr>
                            <!-- Fila 4: Persona que Aprueba y Fecha -->
                            <tr>
                                <td class="label-cell">Persona que Aprueba</td>
                                <td class="input-cell-bordered"><b>EL SOLICITANTE</b></td>
                                <td class="label-cell" style="text-align: right;">Fecha:</td>
                                <td colspan="2" class="line-cell"></td>
                            </tr>
                            <!-- Fila 5: Contrato N° (alineado a la derecha) -->
                            <tr>
                                <td colspan="3"></td> <!-- Celdas de espacio para empujar el contenido a la derecha -->
                                <td class="contract-label-cell">CONTRATO N°</td>
                                <td class="contract-input-cell"></td>
                            </tr>
                            <!-- Fila 6: Etiqueta de Acuerdos -->
                            <tr>
                                <td colspan="5" class="agreements-label-cell">Acuerdos /modificaciones/ servicios adicionales del contrato</td>
                            </tr>
                            <!-- Fila 7: Campo de entrada largo para Acuerdos -->
                            <tr>
                                <td colspan="5" class="long-input-cell"></td>
                            </tr>
                            <!-- Fila 8: Espacio inferior para dar "aire" al diseño -->
                            <tr>
                                <td colspan="5" style="height:4px;"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>



                <!-- 🔙 Botón para volver -->
                <div style="margin-top: 30px; display: flex; justify-content: space-between;">
                    <button onclick="cerrarInforme()" class="btn-cerrar">Cerrar</button>
                    <!-- Nuevo botón "Guardar y Generar PDF" -->
                    <button type="submit" id="btnGuardarInforme" class="btn-guardar">Guardar</button>
                </div>
            </from>

        <footer>Información de contacto</footer>
        </div>
    </div>

  </main>



  <!-- JS básico -->
    <script>
        document.getElementById("cliente-search").addEventListener("keyup", function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll("#cliente-table-body tr");

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });

        function verInforme(dni) {
            window.location.href = `informe.php?dni=${dni}`;
        }
    </script>
    <script>
        function verInforme(dni) {
            // Puedes usar el DNI luego para cargar datos reales
            document.getElementById('informeContainer').style.display = 'block';
            window.scrollTo({ top: document.getElementById('informeContainer').offsetTop - 50, behavior: 'smooth' });
        }

        function cerrarInforme() {
            document.getElementById('informeContainer').style.display = 'none';
        }
    </script>

    <script>
        function cerrarInforme() {
            // 🔹 Generar nuevo código en JS
            const anio = new Date().getFullYear();
            const mes = String(new Date().getMonth() + 1).padStart(2, "0");
            const numero = String(Math.floor(Math.random() * 9999) + 1).padStart(4, "0");
            const nuevoCodigo = `${numero}-${anio}-${mes}-LOT`;

            // 🔹 Cambiar el texto en pantalla
            document.getElementById("codigo-texto").textContent = `COTIZACIÓN N° ${nuevoCodigo}`;

            // 🔹 Ocultar informe (si aplica)
            document.getElementById("informeContainer").style.display = "none";
        }
    </script>

    <script>
       function verInforme(ruc_dni) {
            fetch('../backend/clientes.php?ruc_dni=' + encodeURIComponent(ruc_dni))
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    const cliente = data.cliente || {};

                    document.getElementById('fechaCliente').textContent = new Date().toLocaleDateString('es-PE');
                    document.getElementById('telefonoCliente').textContent = cliente.telefono || '';
                    document.getElementById('nombreCliente').textContent = (cliente.nombres || '') + ' ' + (cliente.apellidos || '');
                    document.getElementById('emailCliente').textContent = cliente.email_actual || '';
                    document.getElementById('contactoCliente').textContent = cliente.persona_contacto || '';
                    document.getElementById('direccionCliente').textContent = cliente.direccion || '';
                    document.getElementById('rucCliente').textContent = cliente.ruc_dni || '';

                    const inputIdCliente = document.getElementById('id_cliente_input');
                    if (inputIdCliente) {
                        inputIdCliente.value = cliente.id_cliente || '';
                        console.log('id_cliente asignado al input oculto:', inputIdCliente.value);
                    } else {
                        console.error('No se encontró el input oculto con id "id_cliente_input"');
                    }

                    document.getElementById('informeContainer').style.display = 'block';
                })
                .catch(error => {
                    alert('Error al cargar los datos del cliente.');
                    console.error(error);
                });
        }

    
    </script>


    <script>
        function verInforme(ruc_dni) {
            fetch(`../backend/filtro_servicios.php?ruc_dni=${encodeURIComponent(ruc_dni)}`)
            .then(async response => {
                const text = await response.text();
                console.log("Respuesta cruda del servidor:", text);

                try {
                    const data = JSON.parse(text);
                    if (data.error) {
                        alert(`Error del servidor: ${data.error}`);
                        return;
                    }
                    mostrarDatosCliente(data.cliente);
                    mostrarTablaServicios(data.servicios);
                    document.getElementById('informeContainer').style.display = 'block';
                } catch (err) {
                    throw new Error("Respuesta no es JSON válido: " + err.message);
                }
            })
            .catch(error => {
                console.error('Error al cargar el informe:', error);
                alert('Error al cargar el informe: ' + error.message);
            });
        }

        function mostrarDatosCliente(cliente) {
            console.log('Mostrando datos del cliente:', cliente);
            document.getElementById('fechaCliente').textContent = new Date().toLocaleDateString('es-PE');
            document.getElementById('telefonoCliente').textContent = cliente.telefono || '';
            document.getElementById('nombreCliente').textContent = `${cliente.nombres || ''} ${cliente.apellidos || ''}`.trim();
            document.getElementById('emailCliente').textContent = cliente.email_actual || '';
            document.getElementById('contactoCliente').textContent = cliente.persona_contacto || '';
            document.getElementById('direccionCliente').textContent = cliente.direccion || '';
            document.getElementById('rucCliente').textContent = cliente.ruc_dni || '';

            const inputIdCliente = document.getElementById('id_cliente_input');
            if (inputIdCliente) {
                inputIdCliente.value = cliente.id_cliente || '';
                console.log('ÉXITO: Se asignó el ID "' + inputIdCliente.value + '" al campo oculto.');
            } else {
                console.error('ERROR: No se encontró el campo <input id="id_cliente_input">');
            }
        }

        // --- FUNCIÓN ACTUALIZADA ---
        function mostrarTablaServicios(servicios) {
            // Log para verificar que el id_servicio llega desde el PHP
            console.log('Mostrando tabla de servicios:', servicios); 
            
            const tablaServicios = document.getElementById('tablaServicios');
            tablaServicios.innerHTML = '';

            if (!servicios || servicios.length === 0) {
                tablaServicios.innerHTML = `<tbody><tr><td colspan="7" style="text-align:center; padding:10px;">No hay servicios para este cliente</td></tr></tbody>`;
                return;
            }

            const thead = document.createElement('thead');
            thead.innerHTML = `
                <tr><th colspan="2" style="background-color: #f79453; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE ENSAYO</th><th colspan="7" style="background-color: #f8ead6; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">${servicios[0].tipo_ensayo || ''}</th></tr>
                <tr><th colspan="2" style="background-color: #f79453; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE MATRIZ</th><th colspan="7" style="background-color: #f8ead6; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">${servicios[0].tipo_matriz || ''}</th></tr>
                <tr><th style="background-color: #29a3bc; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: black;">ENSAYOS</th><th style="background-color: #e0dbc8; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: black;">Nº Muestra</th><th style="background-color: #6d5a9c; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: black;">METODO DE ENSAYO</th><th style="background-color: #ffff00; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: black;">UNIDAD</th><th style="background-color: #5c8cc4; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: black;">MODALIDAD</th><th style="background-color: #000; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: white;">PRECIO UNITARIO</th><th style="background-color: #444; border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px; color: white;">PRECIO TOTAL</th></tr>`;
            tablaServicios.appendChild(thead);

            const tbody = document.createElement('tbody');
            servicios.forEach((servicio, index) => {
                const tr = document.createElement('tr');
                
                // Adjuntamos el ID del servicio a la fila como un atributo 'data-id-servicio'
                // Esto funcionará ahora que tu PHP envía el id_servicio.
                tr.dataset.idServicio = servicio.id_servicio;

                // Log de verificación para cada fila. Esto es lo que esperas ver en la consola.
                console.log(`Fila ${index}: Guardando id_servicio='${servicio.id_servicio}' en la fila.`);
                
                // Construimos el resto del contenido de la fila
                tr.innerHTML = `
                    <td style="border: 1px solid #000; padding: 3px 6px;">${servicio.nombre_ensayo || ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.cantidad_muestras || ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px;">${servicio.metodo_ensayo || ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.unidad_ensayo || ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.modalidad || ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">${typeof servicio.precio_unitario === 'number' ? servicio.precio_unitario.toFixed(2) : ''}</td>
                    <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">${typeof servicio.precio_total === 'number' ? servicio.precio_total.toFixed(2) : ''}</td>
                `;
                tbody.appendChild(tr);
            });
            tablaServicios.appendChild(tbody);
        }
    </script>

    <script>
        // Función principal para dibujar y dar vida a la tabla
        function mostrarTablaServicios(servicios) {
            const tablaServicios = document.getElementById('tablaServicios');
            tablaServicios.innerHTML = ''; // Limpiar la tabla antes de renderizar

            if (servicios.length === 0) {
                tablaServicios.innerHTML = `<tbody><tr><td colspan="7" style="text-align:center; padding:10px;">No hay servicios para este cliente</td></tr></tbody>`;
                return;
            }

            // Agrupar los servicios como antes
            const grupos = {};
            servicios.forEach(s => {
                const key = s.tipo_ensayo + '|' + s.tipo_matriz;
                if (!grupos[key]) {
                    grupos[key] = { tipo_ensayo: s.tipo_ensayo, tipo_matriz: s.tipo_matriz, servicios: [] };
                }
                grupos[key].servicios.push(s);
            });

            let tbody = document.createElement('tbody');

            // Construir la tabla, grupo por grupo
            Object.values(grupos).forEach((grupo, grupoIndex) => {
                // ... (código de encabezados de grupo igual que antes)
                const trTipoEnsayo = document.createElement('tr');
                trTipoEnsayo.innerHTML = `<th colspan="2" style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE ENSAYO</th><th colspan="5" style="border: 1px solid #000; text-align: center; font-weight: normal; padding: 5px;">${grupo.tipo_ensayo}</th>`;
                tbody.appendChild(trTipoEnsayo);
                const trTipoMatriz = document.createElement('tr');
                trTipoMatriz.innerHTML = `<th colspan="2" style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">TIPO DE MATRIZ</th><th colspan="5" style="border: 1px solid #000; text-align: center; font-weight: normal; padding: 5px;">${grupo.tipo_matriz}</th>`;
                tbody.appendChild(trTipoMatriz);
                const trHeaders = document.createElement('tr');
                trHeaders.innerHTML = `<th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">ENSAYOS</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">Nº Muestra</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">METODO DE ENSAYO</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">UNIDAD</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">MODALIDAD</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">PRECIO UNITARIO</th><th style="border: 1px solid #000; text-align: center; font-weight: bold; padding: 5px;">PRECIO TOTAL</th>`;
                tbody.appendChild(trHeaders);

                // Filas con los datos de cada servicio
                grupo.servicios.forEach((servicio, servicioIndex) => {
                    const tr = document.createElement('tr');
                    tr.classList.add('fila-servicio');

                    // --- MODIFICACIÓN PARA GUARDAR ID ---
                    tr.dataset.idServicio = servicio.id_servicio;
                    console.log(`Fila '${servicio.nombre_ensayo}': Guardando id_servicio='${servicio.id_servicio}'`);
                    // --- FIN DE LA MODIFICACIÓN ---

                    const precioUnitarioInicial = (typeof servicio.precio_unitario === 'number') ? servicio.precio_unitario.toFixed(2) : '0.00';

                    tr.innerHTML = `
                        <td style="border: 1px solid #000; padding: 3px 6px;">${servicio.nombre_ensayo || ''}</td>
                        <td class="celda-cantidad" style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.cantidad_muestras || 0}</td>
                        <td style="border: 1px solid #000; padding: 3px 6px;">${servicio.metodo_ensayo || ''}</td>
                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.unidad_ensayo || ''}</td>
                        <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;">${servicio.modalidad || ''}</td>
                        <td style="border: 1px solid #000; padding: 0; text-align: right;">
                            <input type="number" step="0.01" value="${precioUnitarioInicial}" class="input-precio-unitario" style="width: 100%; border: none; text-align: right; padding: 3px 6px; box-sizing: border-box;">
                        </td>
                        <td class="celda-precio-total" style="border: 1px solid #000; padding: 3px 6px; text-align: right;">0.00</td>
                    `;
                    tbody.appendChild(tr);
                });
            });

            tablaServicios.appendChild(tbody);

            let tfoot = document.createElement('tfoot');
            tfoot.innerHTML = `
                <tr>
                    <td colspan="5" style="border: 1px solid #000; font-weight: bold; padding: 5px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span>Los costos incluyen IGV (18%)</span>
                            <span>TOTAL S/:</span>
                        </div>
                    </td>
                    <td style="border: none;"></td>
                    <td id="gran-total-final" style="border: 1px solid #000; text-align: right; font-weight: bold; padding: 3px 6px;">0.00</td>
                </tr>
            `;
            tablaServicios.appendChild(tfoot);

            document.querySelectorAll('.input-precio-unitario').forEach(input => {
                input.addEventListener('input', actualizarCalculos);
            });

            actualizarCalculos();
        }

        // --- FUNCIÓN QUE FALTABA ---
        // Esta función debe estar definida para que la anterior pueda llamarla.
        // Función que se encarga de todos los cálculos y de actualizar la pantalla
        function actualizarCalculos() {
            let subtotal = 0;
            const filas = document.querySelectorAll('.fila-servicio');

            filas.forEach(fila => {
                const cantidad = parseFloat(fila.querySelector('.celda-cantidad').textContent) || 0;
                const precioUnitario = parseFloat(fila.querySelector('.input-precio-unitario').value) || 0;
                const celdaPrecioTotal = fila.querySelector('.celda-precio-total');

                const precioTotalFila = cantidad * precioUnitario;
                celdaPrecioTotal.textContent = precioTotalFila.toFixed(2);
                subtotal += precioTotalFila;
            });

            const igv = subtotal * 0.18;
            const granTotalFinal = subtotal + igv;

            const celdaGranTotal = document.getElementById('gran-total-final');
            celdaGranTotal.textContent = granTotalFinal.toFixed(2);
        }


    </script>

    <script>
        // Se ejecuta cuando todo el contenido de la página se ha cargado
        document.addEventListener('DOMContentLoaded', function() {

            // --- Seleccionar elementos del DOM ---
            const radiosDeclaracion = document.querySelectorAll('input[name="declaracion_conf"]');
            const inputsNormaRef = document.querySelectorAll('[name^="norma_ref_"]');
            const radiosRiesgo = document.querySelectorAll('input[name="riesgo_nivel"]');
            const radioRiesgoNo = document.querySelector('input[name="riesgo_nivel"][value="NO"]');

            /**
            * Habilita o deshabilita los campos dependientes de "Declaración de conformidad".
            * Esto incluye "Norma de referencia" y "Regla de decisión".
            */
            function actualizarCamposDependientes() {
                // Comprobar si la declaración de conformidad es "NO"
                const declaracionEsNo = document.querySelector('input[name="declaracion_conf"][value="NO"]').checked;

                // 1. Lógica para "Norma de referencia"
                inputsNormaRef.forEach(input => {
                    input.disabled = declaracionEsNo; // Deshabilitar si la declaración es "NO"
                    if (declaracionEsNo) {
                        input.value = ''; // Limpiar valor
                        input.style.color = 'black'; // Poner texto en negro
                    } else {
                        input.style.color = ''; // Restaurar color por defecto
                    }
                });

                // 2. Lógica para "Regla de decisión y nivel de riesgo"
                radiosRiesgo.forEach(radio => {
                    radio.disabled = declaracionEsNo; // Deshabilitar si la declaración es "NO"
                });

                // Si se deshabilita, marcar "NO" por defecto en "Regla de decisión"
                if (declaracionEsNo && radioRiesgoNo) {
                    radioRiesgoNo.checked = true;
                }
            }

            // --- Añadir Event Listeners ---

            // Cuando cambie la opción de "Declaración de conformidad", actualizar los campos
            radiosDeclaracion.forEach(radio => radio.addEventListener('change', actualizarCamposDependientes));
            
            // Ejecutar la función una vez al inicio para establecer el estado inicial correcto de la página
            actualizarCamposDependientes();

        });
    </script>

<!-- Incluye la librería html2pdf.js desde un CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        document.getElementById('informeForm').addEventListener('submit', function(event) {
            event.preventDefault();

            // Validación del cliente
            const idClienteVal = document.getElementById('id_cliente_input').value;
            if (!idClienteVal) {
                alert('El campo ID de cliente está vacío. Por favor, selecciona un cliente primero.');
                return;
            }

            const botonGuardar = event.target.querySelector('.btn-guardar');
            botonGuardar.disabled = true;
            botonGuardar.textContent = 'Guardando...';

            const formData = new FormData(this);

            // Crear un array para guardar los detalles de cada servicio.
            const detallesDelInforme = [];
            let subtotalGeneral = 0;

            // Seleccionar filas de servicios
            const filasDeServicios = document.querySelectorAll('.fila-servicio');

            filasDeServicios.forEach(fila => {
                const idServicio = fila.dataset.idServicio;
                const inputUnitario = fila.querySelector('.input-precio-unitario');
                const precioUnitario = inputUnitario ? parseFloat(inputUnitario.value) : 0;
                const celdaTotal = fila.querySelector('.celda-precio-total');
                const precioTotal = celdaTotal ? parseFloat(celdaTotal.textContent) : 0;

                detallesDelInforme.push({
                    id_servicio: idServicio,
                    precio_unitario: precioUnitario,
                    precio_total: precioTotal
                });

                subtotalGeneral += precioTotal;
            });

            // Convertir a JSON
            const detallesJSON = JSON.stringify(detallesDelInforme);

            // Agregar detalles y subtotal al formData
            formData.append('detalles_informe', detallesJSON);
            formData.append('total', subtotalGeneral.toFixed(2));

            // Capturar campos globales
            const periodoCustodia = document.getElementById('periodo_custodia')?.value || '';
            const condicionPago = document.getElementById('condicion_pago')?.value || '';
            const cuentasBancarias = document.getElementById('cuentas_bancarias')?.textContent.trim() || '';

            formData.append('periodo_custodia', periodoCustodia);
            formData.append('condicion_pago', condicionPago);
            formData.append('cuentas_bancarias', cuentasBancarias);

            // Enviar al backend
            fetch('../backend/guardar_informe.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Informe y sus detalles guardados correctamente.');
                } else {
                    alert('Error al guardar los datos: ' + data.message);
                }
            })
            .catch(() => {
                alert('Ocurrió un error de conexión. Inténtalo de nuevo.');
            })
            .finally(() => {
                botonGuardar.disabled = false;
                botonGuardar.textContent = 'Guardar';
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
