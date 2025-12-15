<?php
// Incluir archivos necesarios
require_once 'Includes/Validaciones.php';
require_once 'Conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Inscripción - iTECH</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8b7fb8;
            --secondary-color: #a89fd1;
            --accent-color: #6b5b95;
            --light-purple: #f5f3f9;
            --dark-purple: #4a3f6b;
            --error-color: #d63447;
            --success-color: #7fb881;
            --white: #ffffff;
            --text-dark: #2d2640;
            --text-light: #6b6b6b;
            --border-color: #e0dce8;
            --report-color: #ff6b6b;
            --date-color: #4ecdc4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f3f9 0%, #e8e4f3 100%);
            color: var(--text-dark);
            line-height: 1.6;
            padding: 30px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(139, 127, 184, 0.15);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .university-info {
            position: relative;
            z-index: 1;
        }

        .university-info h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .university-info h2,
        .university-info h3 {
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 4px;
            opacity: 0.95;
        }

        .form-content {
            padding: 40px 50px;
        }

        .form-title {
            color: var(--accent-color);
            text-align: center;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }

        .form-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
            font-size: 14px;
        }

        .required {
            color: var(--error-color);
            margin-left: 2px;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background-color: var(--white);
            color: var(--text-dark);
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 4px rgba(139, 127, 184, 0.1);
            background-color: var(--light-purple);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238b7fb8' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* ========================================
           ESTILOS ULTRA MODERNOS PARA CAMPO DE FECHA
           ======================================== */
        
        .date-field-wrapper {
            position: relative;
            animation: slideInDate 0.5s ease-out;
        }

        @keyframes slideInDate {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .date-label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--date-color);
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .date-label-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
            border-radius: 6px;
            font-size: 12px;
            box-shadow: 0 2px 8px rgba(78, 205, 196, 0.3);
        }

        .date-badge {
            display: inline-block;
            padding: 4px 12px;
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
            color: white;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;
            box-shadow: 0 2px 8px rgba(78, 205, 196, 0.3);
        }

        input[type="date"] {
            width: 100%;
            padding: 16px 20px;
            padding-right: 55px;
            border: 2px solid transparent;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            color: var(--text-dark);
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%) border-box;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            width: 24px;
            height: 24px;
            cursor: pointer;
            opacity: 0;
            position: absolute;
            right: 18px;
        }

        .date-field-wrapper::after {
            content: '📅';
            position: absolute;
            right: 18px;
            bottom: 35px;
            font-size: 20px;
            pointer-events: none;
            filter: drop-shadow(0 2px 4px rgba(78, 205, 196, 0.3));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-3px);
            }
        }

        input[type="date"]:focus {
            outline: none;
            border-color: transparent;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #44a08d 0%, #4ecdc4 100%) border-box;
            box-shadow: 
                0 0 0 4px rgba(78, 205, 196, 0.15),
                0 8px 24px rgba(78, 205, 196, 0.2);
            transform: translateY(-2px);
        }

        input[type="date"]:hover:not(:focus) {
            border-color: transparent;
            background: linear-gradient(#f8fffe, #f8fffe) padding-box,
                        linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%) border-box;
            box-shadow: 0 4px 12px rgba(78, 205, 196, 0.15);
        }

        input[type="date"]:valid {
            background: linear-gradient(#f0fffe, white) padding-box,
                        linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%) border-box;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 12px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            background-color: var(--white);
        }

        .checkbox-item:hover {
            border-color: var(--primary-color);
            background-color: var(--light-purple);
            transform: translateY(-2px);
        }

        .checkbox-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        .checkbox-item label {
            margin-bottom: 0;
            font-weight: 400;
            cursor: pointer;
            flex: 1;
            font-size: 14px;
        }

        .checkbox-item input[type="checkbox"]:checked + label {
            color: var(--accent-color);
            font-weight: 500;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            margin: 40px auto 0;
            min-width: 220px;
            box-shadow: 0 4px 15px rgba(139, 127, 184, 0.3);
            font-family: 'Poppins', sans-serif;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(139, 127, 184, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-report-container {
            text-align: center;
            margin: 30px 0 20px 0;
        }

        .btn-report {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--report-color) 0%, #ff8e8e 100%);
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-report:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
            background: linear-gradient(135deg, #ff5252 0%, var(--report-color) 100%);
        }

        .btn-report:active {
            transform: translateY(-1px);
        }

        .btn-report::before {
            content: '📊';
            font-size: 18px;
            filter: drop-shadow(0 2px 2px rgba(0,0,0,0.2));
        }

        .error-message {
            color: var(--error-color);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message::before {
            content: '⚠';
            font-size: 14px;
        }

        .success-message {
            background: linear-gradient(135deg, var(--success-color) 0%, #6fa871 100%);
            color: white;
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(127, 184, 129, 0.3);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        footer {
            background: linear-gradient(135deg, var(--light-purple) 0%, #e8e4f3 100%);
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--border-color);
        }

        footer p {
            margin: 5px 0;
        }

        footer p:first-child {
            font-weight: 600;
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            .form-content {
                padding: 30px 25px;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr;
            }

            header {
                padding: 30px 20px;
            }

            .university-info h1 {
                font-size: 22px;
            }

            .university-info h2,
            .university-info h3 {
                font-size: 13px;
            }

            .form-title {
                font-size: 24px;
            }

            .btn-report {
                padding: 12px 24px;
                font-size: 14px;
            }

            input[type="date"] {
                padding: 14px 18px;
                padding-right: 45px;
            }
            
            .date-field-wrapper::after {
                right: 15px;
                bottom: 33px;
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px 10px;
            }

            .container {
                border-radius: 15px;
            }

            .form-content {
                padding: 25px 20px;
            }

            .btn-report {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="university-info">
                <h1>UNIVERSIDAD TECNOLÓGICA DE PANAMÁ</h1>
                <h2>FACULTAD DE INGENIERÍA DE SISTEMAS</h2>
                <h3>DEPARTAMENTO DE INGENIERÍA DE SOFTWARE</h3>
                <h3>CARRERA INGENIERÍA DE SOFTWARE</h3>
            </div>
        </header>
        
        <div class="form-content">
            <h2 class="form-title">Formulario de Inscripción - Evento Tecnológico</h2>
            
            <?php
            // Procesamiento del formulario
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Validar datos
                $resultado_validacion = validarFormulario($_POST);
                $errores = $resultado_validacion['errores'];
                $datos_limpios = $resultado_validacion['datos_limpios'];
                
                // Si no hay errores, guardar en la base de datos
                if (empty($errores)) {
                    require_once 'Conexion.php';
                    $db = new Conexion();
                    
                    $query = "INSERT INTO inscripciones (nombre, apellido, edad, sexo, pais_residencia, nacionalidad, temas_tecnologicos, correo, celular, observaciones, fecha_inscripcion) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $params = [
                        $datos_limpios['nombre'], 
                        $datos_limpios['apellido'], 
                        $datos_limpios['edad'], 
                        $datos_limpios['sexo'], 
                        $datos_limpios['pais_residencia'], 
                        $datos_limpios['nacionalidad'], 
                        $datos_limpios['temas_tecnologicos'], 
                        $datos_limpios['correo'], 
                        $datos_limpios['celular'], 
                        $datos_limpios['observaciones'], 
                        $datos_limpios['fecha_formulario']
                    ];
                    
                    if ($db->ejecutarConsulta($query, $params)) {
                        echo '<div class="success-message">¡Inscripción realizada con éxito! Sus datos han sido guardados.</div>';
                        // Limpiar variables
                        $datos_limpios = [];
                        $temas_tecnologicos_seleccionados = [];
                    } else {
                        echo '<div class="error-message">Error al guardar los datos. Por favor, intente nuevamente.</div>';
                    }
                } else {
                    // Si hay errores, mantener los datos para rellenar el formulario
                    $datos_limpios = $resultado_validacion['datos_limpios'];
                    $temas_tecnologicos_seleccionados = isset($_POST['temas_tecnologicos']) ? $_POST['temas_tecnologicos'] : [];
                }
            }
            ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="nombre">Nombre <span class="required">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo isset($datos_limpios['nombre']) ? $datos_limpios['nombre'] : ''; ?>" required>
                    <?php if (isset($errores['nombre'])): ?>
                        <div class="error-message"><?php echo $errores['nombre']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="apellido">Apellido <span class="required">*</span></label>
                    <input type="text" id="apellido" name="apellido" value="<?php echo isset($datos_limpios['apellido']) ? $datos_limpios['apellido'] : ''; ?>" required>
                    <?php if (isset($errores['apellido'])): ?>
                        <div class="error-message"><?php echo $errores['apellido']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="edad">Edad <span class="required">*</span></label>
                    <input type="number" id="edad" name="edad" min="1" max="120" value="<?php echo isset($datos_limpios['edad']) ? $datos_limpios['edad'] : ''; ?>" required>
                    <?php if (isset($errores['edad'])): ?>
                        <div class="error-message"><?php echo $errores['edad']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="sexo">Sexo <span class="required">*</span></label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Seleccione...</option>
                        <option value="Masculino" <?php echo (isset($datos_limpios['sexo']) && $datos_limpios['sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                        <option value="Femenino" <?php echo (isset($datos_limpios['sexo']) && $datos_limpios['sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                        <option value="Otro" <?php echo (isset($datos_limpios['sexo']) && $datos_limpios['sexo'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                    </select>
                    <?php if (isset($errores['sexo'])): ?>
                        <div class="error-message"><?php echo $errores['sexo']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="pais_residencia">País de Residencia <span class="required">*</span></label>
                    <select id="pais_residencia" name="pais_residencia" required>
                        <option value="">Seleccione...</option>
                        <option value="Panamá" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'Panamá') ? 'selected' : ''; ?>>Panamá</option>
                        <option value="Argentina" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
                        <option value="México" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'México') ? 'selected' : ''; ?>>México</option>
                        <option value="Colombia" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
                        <option value="España" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'España') ? 'selected' : ''; ?>>España</option>
                        <option value="Estados Unidos" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'Estados Unidos') ? 'selected' : ''; ?>>Estados Unidos</option>
                        <option value="Otro" <?php echo (isset($datos_limpios['pais_residencia']) && $datos_limpios['pais_residencia'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                    </select>
                    <?php if (isset($errores['pais_residencia'])): ?>
                        <div class="error-message"><?php echo $errores['pais_residencia']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="nacionalidad">Nacionalidad <span class="required">*</span></label>
                    <select id="nacionalidad" name="nacionalidad" required>
                        <option value="">Seleccione...</option>
                        <option value="Panameña" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Panameña') ? 'selected' : ''; ?>>Panameña</option>
                        <option value="Argentina" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
                        <option value="Mexicana" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Mexicana') ? 'selected' : ''; ?>>Mexicana</option>
                        <option value="Colombiana" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Colombiana') ? 'selected' : ''; ?>>Colombiana</option>
                        <option value="Española" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Española') ? 'selected' : ''; ?>>Española</option>
                        <option value="Estadounidense" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Estadounidense') ? 'selected' : ''; ?>>Estadounidense</option>
                        <option value="Otra" <?php echo (isset($datos_limpios['nacionalidad']) && $datos_limpios['nacionalidad'] == 'Otra') ? 'selected' : ''; ?>>Otra</option>
                    </select>
                    <?php if (isset($errores['nacionalidad'])): ?>
                        <div class="error-message"><?php echo $errores['nacionalidad']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Temas Tecnológicos que le gustaría aprender <span class="required">*</span></label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="inteligencia_artificial" name="temas_tecnologicos[]" value="Inteligencia Artificial" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Inteligencia Artificial', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="inteligencia_artificial">Inteligencia Artificial</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="desarrollo_web" name="temas_tecnologicos[]" value="Desarrollo Web" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Desarrollo Web', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="desarrollo_web">Desarrollo Web</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="ciencia_datos" name="temas_tecnologicos[]" value="Ciencia de Datos" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Ciencia de Datos', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="ciencia_datos">Ciencia de Datos</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="blockchain" name="temas_tecnologicos[]" value="Blockchain" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Blockchain', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="blockchain">Blockchain</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="realidad_virtual" name="temas_tecnologicos[]" value="Realidad Virtual" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Realidad Virtual', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="realidad_virtual">Realidad Virtual</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="iot" name="temas_tecnologicos[]" value="Internet de las Cosas (IoT)" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Internet de las Cosas (IoT)', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="iot">Internet de las Cosas (IoT)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="ciberseguridad" name="temas_tecnologicos[]" value="Ciberseguridad" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Ciberseguridad', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="ciberseguridad">Ciberseguridad</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="desarrollo_movil" name="temas_tecnologicos[]" value="Desarrollo Móvil" 
                                <?php echo (isset($temas_tecnologicos_seleccionados) && in_array('Desarrollo Móvil', $temas_tecnologicos_seleccionados)) ? 'checked' : ''; ?>>
                            <label for="desarrollo_movil">Desarrollo Móvil</label>
                        </div>
                    </div>
                    <?php if (isset($errores['temas_tecnologicos'])): ?>
                        <div class="error-message"><?php echo $errores['temas_tecnologicos']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="correo">Correo Electrónico <span class="required">*</span></label>
                    <input type="email" id="correo" name="correo" value="<?php echo isset($datos_limpios['correo']) ? $datos_limpios['correo'] : ''; ?>" required>
                    <?php if (isset($errores['correo'])): ?>
                        <div class="error-message"><?php echo $errores['correo']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="celular">Número de Celular <span class="required">*</span></label>
                    <input type="text" id="celular" name="celular" value="<?php echo isset($datos_limpios['celular']) ? $datos_limpios['celular'] : ''; ?>" required>
                    <?php if (isset($errores['celular'])): ?>
                        <div class="error-message"><?php echo $errores['celular']; ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="observaciones">Observaciones o Consulta sobre el evento</label>
                    <textarea id="observaciones" name="observaciones" rows="4"><?php echo isset($datos_limpios['observaciones']) ? $datos_limpios['observaciones'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <div class="date-field-wrapper">
                        <label for="fecha_formulario" class="date-label">
                            <span class="date-label-icon">📅</span>
                            Fecha de Inscripción
                            <span class="required">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="fecha_formulario" 
                            name="fecha_formulario" 
                            value="<?php echo isset($datos_limpios['fecha_formulario']) ? date('Y-m-d', strtotime($datos_limpios['fecha_formulario'])) : date('Y-m-d'); ?>" 
                            required
                        >
                        <?php if (isset($errores['fecha_formulario'])): ?>
                            <div class="error-message"><?php echo $errores['fecha_formulario']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">Enviar Inscripción</button>
            </form>
            
            <div class="btn-report-container">
                <a href="reporte.php" class="btn-report">
                    Ver Reporte de Inscripciones
                </a>
            </div>
        </div>
        
        <footer>
            <p>© <?php echo date('Y'); ?> iTECH. All rights reserved.</p>
            <p>Contacto: info@itech.com | Tel: +507 123-4567</p>
        </footer>
    </div>
</body>
</html>