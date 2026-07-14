<?php
// Requerimos el archivo de conexión del Estudiante 2 y tu clase de auditoría
require_once 'conexion.php'; 
require_once 'auditoria.php';

// 1. Instanciar la conexión y el objeto de optimización
$database = new Conexion(); // Ajusta el nombre de la clase según lo que programe tu compañero 2
$db = $database->conectar(); // Ajusta el método de conexión
$auditoria = new Auditoria($db);

// 2. Capturar filtros del usuario (si no hay búsqueda, por defecto busca vacíos)
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// 3. Límite estricto de registros para proteger la memoria del servidor
$limiteRegistros = 10; 

// 4. Obtener resultados de la consulta optimizada
$stmt = $auditoria->obtenerDatosOptimizado($buscar, $limiteRegistros);
$totalResultados = $stmt->rowCount();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Analista de Optimización</title>
    <style>
        :root {
            --primary-color: #2b579a;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-color: #333333;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0 0; font-size: 14px; opacity: 0.9; }
        .card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .form-group {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
        }
        button:hover {
            background-color: #1e3d70;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background-color: #f9fafb;
            color: #4b5563;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f9fafb;
        }
        .badge {
            background-color: #def7ec;
            color: #03543f;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .alert {
            padding: 15px;
            background-color: #feecf0;
            color: #cc0f35;
            border-radius: 4px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Encabezado del Dashboard -->
    <div class="header">
        <h1>Dashboard de Auditoría de Datos</h1>
        <p>Rol: Estudiante 5 - Analista de Optimización | UNEFA</p>
    </div>

    <!-- Filtro de Búsqueda -->
    <div class="card">
        <h3>Buscador de Auditoría Rápida</h3>
        <form method="GET" action="index.php" class="form-group">
            <input type="text" name="buscar" placeholder="Buscar por usuario o email..." value="<?php echo htmlspecialchars($buscar); ?>">
            <button type="submit">Ejecutar SELECT</button>
            <?php if (!empty($buscar)): ?>
                <a href="index.php" style="align-self: center; color: #cc0f35; text-decoration: none;">Limpiar filtro</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla de Resultados -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3>Resultados de la Consulta</h3>
            <span class="badge">Límite de memoria: <?php echo $limiteRegistros; ?> filas</span>
        </div>

        <?php if ($totalResultados > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Email de Registro</th>
                        <th>Fecha de Creación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo $row['creado_en']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert">
                No se encontraron registros que coincidan con la búsqueda, o la base de datos está vacía.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>