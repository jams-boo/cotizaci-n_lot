<?php
// Conexión principal
include("../conexion/conexion_bdcotizacion_lot.php");

// Traer todos los tipos de ensayo (distintos)
$sqlTiposEnsayo = "SELECT DISTINCT tipo_ensayo FROM control_procedimientos";
$resultTipos = $conexion->query($sqlTiposEnsayo);
$tiposEnsayo = [];
if ($resultTipos && $resultTipos->num_rows > 0) {
    while ($filaTipo = $resultTipos->fetch_assoc()) {
        $tiposEnsayo[] = $filaTipo['tipo_ensayo'];
    }
}

// Traer todos los tipos de matriz (distintos)
$sqlTiposMatriz = "SELECT DISTINCT matriz FROM control_procedimientos";
$resultMatriz = $conexion->query($sqlTiposMatriz);
$tiposMatriz = [];
if ($resultMatriz && $resultMatriz->num_rows > 0) {
    while ($filaMatriz = $resultMatriz->fetch_assoc()) {
        $tiposMatriz[] = $filaMatriz['matriz'];
    }
}

// Traer todos los nombres de ensayo (distintos)
$sqlNombresEnsayo = "SELECT DISTINCT ensayo FROM control_procedimientos";
$resultEnsayo = $conexion->query($sqlNombresEnsayo);
$nombresEnsayo = [];
if ($resultEnsayo && $resultEnsayo->num_rows > 0) {
    while ($filaEnsayo = $resultEnsayo->fetch_assoc()) {
        $nombresEnsayo[] = $filaEnsayo['ensayo'];  // Aquí debe ser 'ensayo'
    }
}



// Consulta para traer unidades únicas
$sqlUnidades = "SELECT DISTINCT unidad FROM control_procedimientos";
$resultUnidades = $conexion->query($sqlUnidades);

$unidades = [];
if ($resultUnidades && $resultUnidades->num_rows > 0) {
    while ($filaUnidad = $resultUnidades->fetch_assoc()) {
        $unidades[] = $filaUnidad['unidad'];
    }
}

// Consulta para traer los servicios
$sql = "SELECT tipo_ensayo, matriz, ensayo, metodo_ensayo, unidad, referencia, formula, control_encargado FROM control_procedimientos";
$result = $conexion->query($sql);

if (!$result) {
    die("Error en la consulta: " . $conexion->error);
}
?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Formulario de Servicio de Laboratorio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="../../css/styles.css" />
<style>
    .input-error {
        border-color: red;
    }

    .error-message {
        color: red;
        font-size: 0.85em;
        margin-top: 4px;
    }
</style>

</head>

<body>
    <!-- Encabezado con menú -->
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
    <main>
        <!-- Encabezado del formulario -->
        <div class="form-header">
            <h1>Solicitud de Servicio de Laboratorio</h1>
            <p>Complete el formulario para solicitar nuestros servicios de análisis. Los campos marcados con * son
                obligatorios.</p>
        </div>

        <!-- Progreso del formulario -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="progress-bar" id="progress-bar"></div>
                <div class="step active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Cliente</div>
                </div>
                <div class="step" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Servicio</div>
                </div>
                <div class="step" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Confirmación</div>
                </div>
            </div>
        </div>

        <!-- Formulario principal -->
        <div class="form-card">
            <div class="form-container">
                <form id="laboratorioForm" method="POST" action="../backend/guardar_clientes.php">
                    
                    <!-- Sección 1: Datos del Cliente -->
                    <div class="section active" id="section-1" data-section="1">
                        <h2 class="section-title"><i class="fas fa-user-tie"></i> Datos del Cliente</h2>
                        <div class="form-grid">
                            <div class="form-grid">

                            <div class="form-group">
                                <label for="nombre">Nombres Completos*</label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input 
                                        type="text" 
                                        id="nombre" 
                                        name="nombre" 
                                        placeholder="Ingrese nombre completo" 
                                        required 
                                        oninput="this.value = this.value.replace(/[0-9]/g, '')" 
                                    />
                                </div>
                                <span class="error-message" id="errorNombre"></span>
                            </div>


                           <div class="form-group">
                                <label for="apellidos">Apellidos*</label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input 
                                        type="text" 
                                        id="apellidos" 
                                        name="apellidos" 
                                        placeholder="Ingrese apellidos" 
                                        required 
                                        oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '')" 
                                    />
                                </div>
                                <span class="error-message" id="errorApellidos"></span>
                            </div>

                            <div class="form-group">
                                <label for="tipoDocumento">Tipo de Documento*</label>
                                <div class="input-group">
                                    <i class="fas fa-id-card"></i>
                                    <select id="tipoDocumento" name="tipoDocumento" required onchange="actualizarLongitudDocumento()">
                                        <option value="">Seleccione</option>
                                        <option value="RUC">RUC</option>
                                        <option value="DNI">DNI</option>
                                    </select>
                                </div>
                                <span class="error-message" id="errorTipoDocumento"></span>
                            </div>

                            <div class="form-group">
                                <label for="numeroDocumento">Número de Documento*</label>
                                <div class="input-group">
                                    <i class="fas fa-hashtag"></i>
                                    <input 
                                        type="text" 
                                        id="numeroDocumento" 
                                        name="numeroDocumento" 
                                        placeholder="Ingrese número" 
                                        required 
                                        oninput="validarNumeroDocumento(this)"
                                    />
                                </div>
                                <span class="error-message" id="documentoError"></span>
                            </div>

                            <div class="form-group" id="campoRazonSocial" style="display: none;">
                                <label for="razonSocial">Razón Social
                                    <span class="tooltip">
                                        <span class="tooltip-icon">?</span>
                                        <span class="tooltip-text">Ingrese la razón social si aplica. Para clientes con RUC es obligatorio.</span>
                                    </span>
                                </label>
                                <div class="input-group">
                                    <i class="fas fa-building"></i>
                                    <input type="text" id="razonSocial" name="razonSocial" placeholder="Opcional para DNI" />
                                </div>
                                <span class="error-message" id="errorRazonSocial"></span>
                            </div>


                            <div class="form-group">
                                <label for="direccion">Dirección*</label>
                                <div class="input-group">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" id="direccion" name="direccion" placeholder="Ingrese dirección completa" required />
                                </div>
                                <span class="error-message" id="errorDireccion"></span>
                            </div>

                            <div class="form-group">
                                <label for="celular">Celular*</label>
                                <div class="input-group">
                                    <i class="fas fa-mobile-alt"></i>
                                    <input 
                                        type="tel" 
                                        id="celular" 
                                        name="celular" 
                                        placeholder="Ingrese número de 9 dígitos" 
                                        maxlength="9" 
                                        required 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                                    />
                                </div>
                                <span class="error-message" id="celularError"></span>
                            </div>


                           <div class="form-group">
                                <label for="email">Correo Electrónico*</label>
                                <div class="input-group">
                                    <i class="fas fa-envelope"></i>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        placeholder="ejemplo@dominio.com" 
                                        required 
                                        oninput="validarEmail(this)" 
                                    />
                                </div>
                                <span class="error-message" id="emailError"></span>
                            </div>



                            <div class="form-group">
                                <label for="personaResponsable">Persona responsable</label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="personaResponsable" name="personaResponsable" placeholder="Ingrese nombre completo" required />
                                </div>
                                <span class="error-message" id="errorPersonaResponsable"></span>
                            </div>
                        </div>

                        </div>
                        <div class="form-navigation">
                            
                            <button type="button" class="btn-primary" data-next="2">
                                Siguiente <i class="fas fa-arrow-right" style="margin-left: 10px"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Sección 2: Datos del Servicio -->
                    <div class="section" id="section-2" data-section="2">
                        <h2 class="section-title"><i class="fas fa-flask"></i> Datos de Servicio</h2>

                        <div id="servicesContainer">
                            <!-- Bloque de servicio (para clonar) -->
                            <div class="service-block">
                                <div class="form-grid">

                                    <!-- Tipo de Ensayos -->
                                    <div class="form-group">
                                        <label>Tipo de Ensayos*</label>
                                        <div class="input-group">
                                            <i class="fas fa-vial"></i>
                                            <select class="tipoEnsayo" name="tipoEnsayo[]" required>
                                                <option value="">Seleccione</option>
                                                <?php foreach($tiposEnsayo as $tipo): ?>
                                                    <option value="<?= htmlspecialchars($tipo) ?>"><?= htmlspecialchars($tipo) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Tipo de Matriz -->
                                    <div class="form-group">
                                        <label>Tipo de Matriz*</label>
                                        <div class="input-group">
                                            <i class="fas fa-cube"></i>
                                            <select class="tipoMatriz" name="tipoMatriz[]" required>
                                                <option value="">Seleccione</option>
                                                <?php foreach($tiposMatriz as $matriz): ?>
                                                    <option value="<?= htmlspecialchars($matriz) ?>"><?= htmlspecialchars($matriz) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Nombre del Ensayo -->
                                    <div class="form-group">
                                        <label>Nombre del Ensayo*</label>
                                        <div class="input-group">
                                            <i class="fas fa-tag"></i>
                                            <select class="nombreEnsayo" name="nombreEnsayo[]" required>
                                                <option value="">Seleccione</option>
                                                <?php foreach ($nombresEnsayo as $ensayo): ?>
                                                    <option value="<?= htmlspecialchars($ensayo, ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars($ensayo, ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Método de Ensayo -->
                                    <div class="form-group">
                                        <label>Método de Ensayo*</label>
                                        <div class="input-group">
                                            <i class="fas fa-microscope"></i>
                                            <input type="text" class="metodoEnsayo" name="metodoEnsayo[]" value="" required />
                                        </div>
                                    </div>

                                    <!-- Unidad de Ensayo -->
                                    <div class="form-group">
                                        <label>Unidad de Ensayo*</label>
                                        <div class="input-group">
                                            <i class="fas fa-ruler"></i>
                                            <select class="unidadEnsayo" name="unidadEnsayo[]" required>
                                                <option value="">Seleccione</option>
                                                <?php foreach ($unidades as $unidad): ?>
                                                    <option value="<?= htmlspecialchars($unidad) ?>"><?= htmlspecialchars($unidad) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Cantidad de Muestras -->
                                    <div class="form-group">
                                        <label for="cantidadMuestras">Cantidad de Muestras*</label>
                                        <div class="input-group">
                                            <i class="fas fa-sort-numeric-up"></i>
                                            <input type="number" id="cantidadMuestras" name="cantidadMuestras[]" value="" placeholder="Ej: 7" required />
                                        </div>
                                    </div>

                                    <!-- Modalidad -->
                                    <div class="form-group">
                                        <label for="modalidad">Modalidad*</label>
                                        <div class="input-group">
                                            <i class="fas fa-briefcase"></i>
                                            <select id="modalidad" name="modalidad[]" required>
                                                <option value="">Seleccione</option>
                                                <option value="Acreditado">Acreditado</option>
                                                <option value="No Acreditado">No Acreditado</option>
                                                <option value="Subcontratado">Subcontratado</option>
                                                <option value="Tercerizado">Tercerizado</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <button type="button" class="btn-secondary remove-service" style="margin-top: 1rem;">
                                    <i class="fas fa-trash-alt"></i> Eliminar Servicio
                                </button>
                                <hr style="margin: 2rem 0;">
                            </div>
                        </div>

                        <button type="button" class="btn-outline" id="addService">
                            <i class="fas fa-plus"></i> Agregar otro servicio
                        </button>

                        <div class="form-navigation">
                            <button type="button" class="btn-secondary" data-prev="1">
                                <i class="fas fa-arrow-left"></i> Atrás
                            </button>
                            <button type="button" class="btn-primary" data-next="3">
                                Siguiente <i class="fas fa-arrow-right" style="margin-left: 10px"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Sección 3: Confirmación -->
                    <div class="section" id="section-3" data-section="3">
                        <h2 class="section-title"><i class="fas fa-check-circle"></i> Confirmación</h2>
                        <div class="confirmation-content">
                            <p>Por favor, revise la información ingresada a continuación y confirme que todo es
                                correcto:</p>
                            <br>
                            <div id="summaryContainer">
                                <!-- Aquí se inyectará dinámicamente el resumen -->
                            </div>
                            <div style="margin: 1.5rem 0;">
                                <label>
                                    <input type="checkbox" id="confirmCheck" style="width: 10px;" required>
                                    Todo conforme con el registro
                                </label>
                            </div>
                        </div>
                        <div class="form-navigation">
                            <button type="button" class="btn-secondary" data-prev="2">
                                <i class="fas fa-arrow-left"></i> Atrás
                            </button>
                            <button type="submit" class="btn-primary">
                                Enviar Datos <i class="fas fa-paper-plane" style="margin-left: 10px"></i>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </main>

    <!-- Modal (se muestra al enviar el formulario) -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">¡Enhorabuena!</h2>
                <button class="modal-close" id="modalClose">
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
                <p>Estimado cliente, su respuesta ha sido registrada satisfactoriamente. LOT Internacional agradece su
                    confianza.</p>
            </div>
        </div>
    </div>


    <!-- JS -->
    <script>
        function toggleSubmenu() {
            const submenu = document.getElementById('submenuChecklist');
            submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }
    </script>

    <!-- cargado automatico -->
    <script>
       document.addEventListener('DOMContentLoaded', function () {
            const addServiceButton = document.getElementById('addService');
            const servicesContainer = document.getElementById('servicesContainer');

            // Función para actualizar visibilidad botones eliminar
            function updateRemoveButtons() {
                const serviceBlocks = document.querySelectorAll('.service-block');
                serviceBlocks.forEach(block => {
                    const removeButton = block.querySelector('.remove-service');
                    removeButton.style.display = serviceBlocks.length > 1 ? 'block' : 'none';
                });
            }

            // Función para cargar datos relacionados en un bloque específico
            function cargarDatosRelacionados(block) {
                const tipoEnsayoSelect = block.querySelector('.tipoEnsayo');
                const tipoMatrizSelect = block.querySelector('.tipoMatriz');
                const nombreEnsayoSelect = block.querySelector('.nombreEnsayo');
                const metodoEnsayoInput = block.querySelector('.metodoEnsayo');
                const unidadEnsayoSelect = block.querySelector('.unidadEnsayo');

                let datosEnsayos = [];

                const tipoEnsayo = tipoEnsayoSelect.value;
                const tipoMatriz = tipoMatrizSelect.value;

                if (tipoEnsayo && tipoMatriz) {
                    const url = `../backend/getEnsayoData.php?tipoEnsayo=${encodeURIComponent(tipoEnsayo)}&tipoMatriz=${encodeURIComponent(tipoMatriz)}`;

                    fetch(url)
                        .then(response => response.json())
                        .then(data => {
                            datosEnsayos = data;

                            nombreEnsayoSelect.innerHTML = '<option value="">Seleccione</option>';
                            unidadEnsayoSelect.innerHTML = '<option value="">Seleccione</option>';
                            metodoEnsayoInput.value = '';

                            if (Array.isArray(data) && data.length > 0) {
                                data.forEach(item => {
                                    nombreEnsayoSelect.innerHTML += `<option value="${item.ensayo}">${item.ensayo}</option>`;
                                    unidadEnsayoSelect.innerHTML += `<option value="${item.unidad}">${item.unidad}</option>`;
                                });

                                nombreEnsayoSelect.value = data[0].ensayo;
                                metodoEnsayoInput.value = data[0].metodo_ensayo;
                                unidadEnsayoSelect.value = data[0].unidad;
                            } else {
                                metodoEnsayoInput.value = '';
                                unidadEnsayoSelect.value = '';
                            }

                            // Evento para actualizar método y unidad al cambiar nombreEnsayo en este bloque
                            nombreEnsayoSelect.onchange = () => {
                                const seleccionado = nombreEnsayoSelect.value;
                                const dato = datosEnsayos.find(item => item.ensayo === seleccionado);
                                if (dato) {
                                    metodoEnsayoInput.value = dato.metodo_ensayo;
                                    unidadEnsayoSelect.value = dato.unidad;
                                } else {
                                    metodoEnsayoInput.value = '';
                                    unidadEnsayoSelect.value = '';
                                }
                            };

                        })
                        .catch(error => {
                            console.error('Error al cargar datos:', error);
                        });
                } else {
                    nombreEnsayoSelect.innerHTML = '<option value="">Seleccione</option>';
                    unidadEnsayoSelect.innerHTML = '<option value="">Seleccione</option>';
                    metodoEnsayoInput.value = '';
                }
            }

            // Función para asignar eventos a un bloque (al clonar o al inicio)
            function asignarEventosABloque(block) {
                const tipoEnsayoSelect = block.querySelector('.tipoEnsayo');
                const tipoMatrizSelect = block.querySelector('.tipoMatriz');
                const removeBtn = block.querySelector('.remove-service');

                tipoEnsayoSelect.addEventListener('change', () => cargarDatosRelacionados(block));
                tipoMatrizSelect.addEventListener('change', () => cargarDatosRelacionados(block));
                removeBtn.addEventListener('click', () => {
                    block.remove();
                    updateRemoveButtons();
                });
            }

            // Inicialización: asignar eventos al primer bloque
            const primerBloque = document.querySelector('.service-block');
            asignarEventosABloque(primerBloque);
            updateRemoveButtons();

            // Agregar nuevo bloque al hacer click en "Agregar servicio"
            addServiceButton.addEventListener('click', () => {
                const newBlock = primerBloque.cloneNode(true);
                // Limpiar valores en selects e inputs del nuevo bloque
                newBlock.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
                newBlock.querySelectorAll('input').forEach(input => {
                    if(input.classList.contains('metodoEnsayo')){
                        input.value = 'AOAC 2005.06'; // valor por defecto ejemplo
                    } else {
                        input.value = '';
                    }
                });
                servicesContainer.appendChild(newBlock);
                asignarEventosABloque(newBlock);
                updateRemoveButtons();
            });
        });

    </script>

     <!-- validaciones -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('laboratorioForm');
    const summaryContainer = document.getElementById('summaryContainer');
    const sections = document.querySelectorAll('.section');
    const confirmCheck = document.getElementById('confirmCheck');
    const tipoDocumento = document.getElementById("tipoDocumento");
    const numeroDocumento = document.getElementById("numeroDocumento");
    const razonSocialDiv = document.getElementById("campoRazonSocial");
    const emailInput = form.email;
    const emailErrorSpan = document.getElementById("emailError");

    const progressBar = document.getElementById('progress-bar');
    const steps = document.querySelectorAll('.progress-steps .step');

    let currentSection = 0;

    function showSection(index) {
        sections.forEach((sec, i) => {
            sec.classList.toggle('active', i === index);
        });
        currentSection = index;

        const step = index + 1;
        steps.forEach(s => {
            const stepNumber = parseInt(s.getAttribute('data-step'));
            if (stepNumber < step) {
                s.classList.add('completed');
                s.classList.remove('active');
            } else if (stepNumber === step) {
                s.classList.add('active');
                s.classList.remove('completed');
            } else {
                s.classList.remove('active', 'completed');
            }
        });

        const totalSteps = steps.length;
        const progressPercent = ((step - 1) / (totalSteps - 1)) * 100;
        if (progressBar) progressBar.style.width = progressPercent + '%';

        if (index === 2) {
            generarResumen();
        }
    }

    function mostrarError(input, mensaje) {
        const span = input.parentElement.nextElementSibling;
        input.classList.add('input-error');
        span.textContent = mensaje;
        span.style.display = 'block';
    }

    function limpiarError(input) {
        const span = input.parentElement.nextElementSibling;
        input.classList.remove('input-error');
        span.textContent = '';
        span.style.display = 'none';
    }

    function validarSeccion1() {
        let valido = true;
        const nombre = form.nombre;
        const apellidos = form.apellidos;
        const razonSocial = form.razonSocial;
        const direccion = form.direccion;
        const celular = form.celular;
        const email = form.email;
        const personaResponsable = form.personaResponsable;

        if (!nombre.value.trim()) {
            mostrarError(nombre, "Este campo es obligatorio.");
            valido = false;
        } else limpiarError(nombre);

        if (!apellidos.value.trim()) {
            mostrarError(apellidos, "Este campo es obligatorio.");
            valido = false;
        } else limpiarError(apellidos);

        if (!tipoDocumento.value.trim()) {
            mostrarError(tipoDocumento, "Seleccione un tipo de documento.");
            valido = false;
        } else limpiarError(tipoDocumento);

        if (!numeroDocumento.value.trim()) {
            mostrarError(numeroDocumento, "Ingrese el número de documento.");
            valido = false;
        } else if (tipoDocumento.value === 'DNI' && !/^\d{8}$/.test(numeroDocumento.value.trim())) {
            mostrarError(numeroDocumento, "DNI debe tener 8 dígitos.");
            valido = false;
        } else if (tipoDocumento.value === 'RUC' && !/^\d{11}$/.test(numeroDocumento.value.trim())) {
            mostrarError(numeroDocumento, "RUC debe tener 11 dígitos.");
            valido = false;
        } else limpiarError(numeroDocumento);

        if (tipoDocumento.value === 'RUC') {
            if (!razonSocial.value.trim()) {
                mostrarError(razonSocial, "Este campo es obligatorio para RUC.");
                valido = false;
            } else limpiarError(razonSocial);
        } else {
            limpiarError(razonSocial);
        }

        if (!direccion.value.trim()) {
            mostrarError(direccion, "Ingrese una dirección válida.");
            valido = false;
        } else limpiarError(direccion);

        if (!/^\d{9}$/.test(celular.value.trim())) {
            mostrarError(celular, "Número de 9 dígitos requerido.");
            valido = false;
        } else limpiarError(celular);

        if (!validarFormatoEmail(email.value.trim())) {
            mostrarError(email, "Ingrese un correo electrónico válido.");
            valido = false;
        } else limpiarError(email);

        if (!personaResponsable.value.trim()) {
            mostrarError(personaResponsable, "Este campo es obligatorio.");
            valido = false;
        } else limpiarError(personaResponsable);

        return valido;
    }

    function validarFormatoEmail(email) {
        const regexBasico = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const dominiosValidos = ['gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com'];

        if (!regexBasico.test(email)) return false;

        const dominio = email.split('@')[1].toLowerCase();
        return dominiosValidos.includes(dominio);
    }

    function generarResumen() {
        summaryContainer.innerHTML = '';

        const tipoDoc = form.tipoDocumento.value;
        const clienteDatos = {
            'Nombre': form.nombre.value,
            'Apellidos': form.apellidos.value,
            'Tipo de Documento': tipoDoc,
            'Número de Documento': form.numeroDocumento.value,
            'Dirección': form.direccion.value,
            'Celular': form.celular.value,
            'Correo Electrónico': form.email.value,
            'Persona Responsable': form.personaResponsable.value
        };

        if (tipoDoc === 'RUC') {
            clienteDatos['Razón Social'] = form.razonSocial.value;
        }

        let resumenHTML = `<h3>Datos del Cliente</h3><table class="resumen-table">`;
        for (const [label, val] of Object.entries(clienteDatos)) {
            resumenHTML += `<tr><td><strong>${label}:</strong></td><td>${val || '-'}</td></tr>`;
        }
        resumenHTML += `</table>`;

        const servicios = form.querySelectorAll('.service-block');
        resumenHTML += `<h3>Datos de Servicio (${servicios.length})</h3>`;

        servicios.forEach((bloque, i) => {
            resumenHTML += `<h4>Servicio ${i + 1}</h4><table class="resumen-table">`;

            const servicioDatos = {
                'Tipo de Ensayo': bloque.querySelector('.tipoEnsayo').value || '-',
                'Tipo de Matriz': bloque.querySelector('.tipoMatriz').value || '-',
                'Nombre del Ensayo': bloque.querySelector('.nombreEnsayo').value || '-',
                'Método de Ensayo': bloque.querySelector('.metodoEnsayo').value || '-',
                'Unidad de Ensayo': bloque.querySelector('.unidadEnsayo').value || '-',
                'Cantidad de Muestras': bloque.querySelector('input[name="cantidadMuestras[]"]').value || '-',
                'Modalidad': bloque.querySelector('select[name="modalidad[]"]').value || '-'
            };

            for (const [label, val] of Object.entries(servicioDatos)) {
                resumenHTML += `<tr><td><strong>${label}:</strong></td><td>${val}</td></tr>`;
            }

            resumenHTML += `</table>`;
        });

        summaryContainer.innerHTML = resumenHTML;
    }

    form.querySelectorAll('[data-next]').forEach(btn => {
        btn.addEventListener('click', function () {
            const nextStep = parseInt(this.getAttribute('data-next'));
            if (currentSection === 0 && !validarSeccion1()) return;
            if (nextStep <= sections.length) {
                showSection(nextStep - 1);
            }
        });
    });

    form.querySelectorAll('[data-prev]').forEach(btn => {
        btn.addEventListener('click', function () {
            const prevStep = parseInt(this.getAttribute('data-prev'));
            if (prevStep >= 1) {
                showSection(prevStep - 1);
            }
        });
    });

    form.addEventListener('submit', function (e) {
        if (!validarSeccion1()) {
            e.preventDefault();
            alert("Completa correctamente los datos del cliente antes de enviar.");
            showSection(0);
            return;
        }

        if (!confirmCheck.checked) {
            e.preventDefault();
            alert('Debe confirmar que todo está conforme antes de enviar.');
            confirmCheck.focus();
        }
    });

    function actualizarLongitudDocumento() {
        const tipo = tipoDocumento.value;
        if (tipo === "DNI") {
            numeroDocumento.setAttribute("maxlength", "8");
            razonSocialDiv.style.display = "none";
            form.razonSocial.value = "";
        } else if (tipo === "RUC") {
            numeroDocumento.setAttribute("maxlength", "11");
            razonSocialDiv.style.display = "block";
        } else {
            numeroDocumento.removeAttribute("maxlength");
            razonSocialDiv.style.display = "none";
            form.razonSocial.value = "";
        }
        numeroDocumento.value = numeroDocumento.value.slice(0, numeroDocumento.maxLength);
    }

    tipoDocumento.addEventListener('change', actualizarLongitudDocumento);
    numeroDocumento.addEventListener('input', () => {
        numeroDocumento.value = numeroDocumento.value.replace(/\D/g, '').slice(0, numeroDocumento.maxLength);
    });

    emailInput.addEventListener('input', () => {
        if (!validarFormatoEmail(emailInput.value.trim())) {
            emailErrorSpan.textContent = '❌ Correo inválido. Use dominios reales como gmail.com';
            emailInput.classList.add('input-error');
        } else {
            emailErrorSpan.textContent = '';
            emailInput.classList.remove('input-error');
        }
    });

    showSection(0);
    actualizarLongitudDocumento();
});
</script>


    <script>
        function validarEmail(input) {
            const email = input.value.trim();
            const errorSpan = document.getElementById('emailError');

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email === '') {
                errorSpan.textContent = '';
                input.classList.remove('input-error');
                return;
            }

            if (!emailRegex.test(email)) {
                errorSpan.textContent = '❌ El correo ingresado no es válido. Asegúrese de usar el formato: ejemplo@dominio.com';
                input.classList.add('input-error');
            } else {
                errorSpan.textContent = '';
                input.classList.remove('input-error');
            }
        }
    </script>




</body>

</html>