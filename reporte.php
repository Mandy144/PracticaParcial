<?php
require_once 'Conexion.php';

$db = new Conexion();

// Consulta corregida - usando las columnas directas en lugar de IDs
$query = "
    SELECT 
        i.*
    FROM inscripciones i
    ORDER BY i.fecha_inscripcion DESC
";

$inscripciones = $db->obtenerRegistros($query);

// Obtener estadísticas
$total_inscripciones = count($inscripciones);
$hombres = 0;
$mujeres = 0;
$otros = 0;

foreach ($inscripciones as $inscripcion) {
    switch ($inscripcion['sexo']) {
        case 'Masculino': $hombres++; break;
        case 'Femenino': $mujeres++; break;
        case 'Otro': $otros++; break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inscripciones - iTECH</title>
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
            --report-color: #ff6b6b;
            --white: #ffffff;
            --text-dark: #2d2640;
            --text-light: #6b6b6b;
            --border-color: #e0dce8;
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
            max-width: 1200px;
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

        .university-info h2 {
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 4px;
            opacity: 0.95;
        }

        .reporte-title {
            color: var(--accent-color);
            text-align: center;
            margin: 35px 0;
            font-size: 32px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }

        .reporte-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--report-color), #ff8e8e);
            border-radius: 2px;
        }

        .estadisticas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
            padding: 0 20px;
        }

        .estadistica-card {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 25px 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(139, 127, 184, 0.2);
            transition: transform 0.3s ease;
        }

        .estadistica-card:hover {
            transform: translateY(-5px);
        }

        .estadistica-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
            font-weight: 500;
        }

        .estadistica-card .numero {
            font-size: 36px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .estadistica-card.masculino { background: linear-gradient(135deg, #3498db, #2980b9); }
        .estadistica-card.femenino { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .estadistica-card.otros { background: linear-gradient(135deg, #95a5a6, #7f8c8d); }
        .estadistica-card.reporte { background: linear-gradient(135deg, var(--report-color), #ff8e8e); }

        .acciones {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
            padding: 0 20px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
            color: white;
        }

        .btn-report {
            background: linear-gradient(135deg, var(--report-color) 0%, #ff8e8e 100%);
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--primary-color) 100%);
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
            font-size: 14px;
        }

        tr:hover {
            background-color: var(--light-purple);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-masculino { 
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        .badge-femenino { 
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        .badge-otro { 
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }

        .sin-datos {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
            font-size: 18px;
        }

        .sin-datos p {
            margin-bottom: 20px;
        }

        .table-container {
            padding: 0 20px 20px;
            overflow-x: auto;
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
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            header {
                padding: 30px 20px;
            }

            .university-info h1 {
                font-size: 22px;
            }

            .university-info h2 {
                font-size: 13px;
            }

            .reporte-title {
                font-size: 26px;
                margin: 25px 0;
            }

            .estadisticas {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                padding: 0 15px;
            }

            .estadistica-card {
                padding: 20px 15px;
            }

            .estadistica-card .numero {
                font-size: 28px;
            }

            .acciones {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .table-container {
                padding: 0 15px 15px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 8px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px 10px;
            }

            .estadisticas {
                grid-template-columns: 1fr;
            }

            .reporte-title {
                font-size: 22px;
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
                <h2>DEPARTAMENTO DE INGENIERÍA DE SOFTWARE</h2>
                <h2>CARRERA INGENIERÍA DE SOFTWARE</h2>
            </div>
        </header>

        <h2 class="reporte-title">Reporte de Inscripciones - Evento Tecnológico</h2>

        <!-- Estadísticas -->
        <div class="estadisticas">
            <div class="estadistica-card reporte">
                <h3>Total de Inscripciones</h3>
                <div class="numero"><?php echo $total_inscripciones; ?></div>
            </div>
            <div class="estadistica-card masculino">
                <h3>Hombres</h3>
                <div class="numero"><?php echo $hombres; ?></div>
            </div>
            <div class="estadistica-card femenino">
                <h3>Mujeres</h3>
                <div class="numero"><?php echo $mujeres; ?></div>
            </div>
            <div class="estadistica-card otros">
                <h3>Otros</h3>
                <div class="numero"><?php echo $otros; ?></div>
            </div>
        </div>

        <div class="acciones">
            <a href="index.php" class="btn btn-primary">
                📝 Nueva Inscripción
            </a>
            <button onclick="window.print()" class="btn btn-report">
                🖨️ Imprimir Reporte
            </button>
        </div>

        <?php if (count($inscripciones) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre Completo</th>
                            <th>Edad</th>
                            <th>Sexo</th>
                            <th>País Residencia</th>
                            <th>Nacionalidad</th>
                            <th>Temas de Interés</th>
                            <th>Correo</th>
                            <th>Celular</th>
                            <th>Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscripciones as $index => $inscripcion): ?>
                        <tr>
                            <td><strong><?php echo $index + 1; ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($inscripcion['nombre'] . ' ' . $inscripcion['apellido']); ?></strong></td>
                            <td><?php echo $inscripcion['edad']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($inscripcion['sexo']); ?>">
                                    <?php echo $inscripcion['sexo']; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($inscripcion['pais_residencia']); ?></td>
                            <td><?php echo htmlspecialchars($inscripcion['nacionalidad']); ?></td>
                            <td><?php echo htmlspecialchars($inscripcion['temas_tecnologicos']); ?></td>
                            <td><?php echo htmlspecialchars($inscripcion['correo']); ?></td>
                            <td><?php echo htmlspecialchars($inscripcion['celular']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="sin-datos">
                <p>No hay inscripciones registradas.</p>
                <a href="index.php" class="btn btn-primary">Realizar primera inscripción</a>
            </div>
        <?php endif; ?>

        <footer>
            <p>© <?php echo date('Y'); ?> iTECH. All rights reserved.</p>
            <p>Reporte generado el: <?php echo date('d/m/Y H:i:s'); ?></p>
        </footer>
    </div>

    <script>
        // Agregar funcionalidad de búsqueda/filtro (opcional)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Reporte cargado correctamente. Total de inscripciones: <?php echo $total_inscripciones; ?>');
        });
    </script>
</body>
</html>