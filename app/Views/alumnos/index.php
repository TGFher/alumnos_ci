<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Alumnos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 24px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f4f4f4;
        }

        .btn {
            background: #111;
            color: #fff;
            padding: 10px 14px;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="top">
        <h2>Listado de alumnos</h2>
        <a class="btn" href="/alumnos/create">+ Agregar alumno</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($alumnos)): ?>
                <?php foreach ($alumnos as $a): ?>
                    <tr>
                        <td><?= esc($a['id']) ?></td>
                        <td><?= esc($a['nombre']) ?></td>
                        <td><?= esc($a['apellido']) ?></td>
                        <td><?= esc($a['telefono']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No hay alumnos registrados todavía.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>