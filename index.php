<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Formulario de Servicio de Laboratorio</title>
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- SweetAlert2 (opcional, ya estaba en tu código) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- ESTILOS GENERALES --- */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* --- ESTILOS DEL ENCABEZADO (HEADER) --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 1rem;
            position: relative; /* Para el menú desplegable */
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo .fa-flask {
            margin-right: 10px;
        }

        .nav {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav li {
            padding: 0 15px;
        }

        .nav li a {
            color: white;
            display: flex;
            align-items: center;
            gap: 8px; /* Espacio entre icono y texto */
            padding: 10px;
            transition: background-color 0.3s;
            border-radius: 5px;
        }

        .nav li a:hover {
            background-color: #555;
        }

        .submenu {
            display: none;
            position: absolute;
            background-color: #444;
            list-style: none;
            padding: 10px 0;
            margin-top: 10px;
            border-radius: 5px;
        }

        .submenu li a {
            padding: 10px 20px;
        }

        .menu-toggle {
            display: none; /* Oculto en escritorio */
            cursor: pointer;
        }

        .bar {
            display: block;
            width: 25px;
            height: 3px;
            margin: 5px auto;
            background-color: white;
        }

        /* --- ESTILOS DEL CONTENIDO PRINCIPAL (MAIN) --- */
        main {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 70px); /* Resta la altura del header para ocupar el resto */
            background-color: #000000;
            color: #ffffff;
            text-align: center;
            padding: 2rem;
            box-sizing: border-box;
        }

        .welcome-container h1 {
            font-size: 3.5rem;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .welcome-container h2 {
            font-size: 2rem;
            color: #cccccc;
            margin-bottom: 3rem;
            font-weight: 300;
        }

        .main-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap; /* Para que los botones se ajusten en pantallas pequeñas */
            justify-content: center;
        }

        .main-btn {
            background-color: #007bff; /* Un color azul para destacar */
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .main-btn:hover {
            background-color: #0056b3;
            transform: translateY(-3px); /* Efecto de elevación */
        }


        /* --- RESPONSIVE DESIGN (Ejemplo para el menú) --- */
        @media (max-width: 768px) {
            .nav {
                display: none; /* Oculta el menú principal */
                flex-direction: column;
                width: 100%;
                position: absolute;
                top: 70px; /* Altura del navbar */
                left: 0;
                background-color: #333;
            }

            .nav.active {
                display: flex; /* Muestra el menú cuando está activo */
            }

            .menu-toggle {
                display: block; /* Muestra el icono de hamburguesa */
            }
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
                <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="./php/laboratorio/laboratorio.php"><i class="fas fa-file-invoice-dollar"></i> Cotización</a></li>
                <li>
                    <a href="#" onclick="toggleSubmenu(event)"><i class="fas fa-tasks"></i> Checklist <i class="fas fa-caret-down"></i></a>
                    <ul id="submenuChecklist" class="submenu">
                        <li><a href="./php/checkmetodo/Cenizas_Pescado.php">Cenizas de Harina de Pescado</a></li>
                        <li><a href="./php/checkmetodo/Dureza_Agua.php">Dureza del Agua</a></li>
                    </ul>
                </li>
                <li><a href="./php/informe/informe.php"><i class="fas fa-file-alt"></i> Informe</a></li>
            </ul>
        </nav>
    </header>

    <!-- Contenido principal -->
    <main>
        <div class="welcome-container">
            <h1>Bienvenido a Lot Internacional</h1>
            <h2>Sistema de Cotización</h2>
            <div class="main-buttons">
                <!-- Botones replicados del header -->
                <a href="index.php" class="main-btn"><i class="fas fa-home"></i> Inicio</a>
                <a href="./php/laboratorio/laboratorio.php" class="main-btn"><i class="fas fa-file-invoice-dollar"></i> Realizar Cotización</a>
            </div>
        </div>
    </main>

    <!-- JS para funcionalidades -->
    <script>
        // Función para mostrar/ocultar el submenú de Checklist
        function toggleSubmenu(event) {
            event.preventDefault(); // Previene la navegación
            const submenu = document.getElementById('submenuChecklist');
            submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }

        // Función para el menú de hamburguesa en móviles
        const mobileMenu = document.getElementById('mobile-menu');
        const navMenu = document.getElementById('nav-menu');

        mobileMenu.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    </script>

</body>

</html>