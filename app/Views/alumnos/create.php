<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Agregar alumno</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 24px;
        }

        .card {
            max-width: 420px;
            border: 1px solid #ddd;
            padding: 16px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
        }

        .row {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        .btn {
            background: #111;
            color: #fff;
            padding: 10px 14px;
            text-decoration: none;
            border-radius: 8px;
            border: 0;
            cursor: pointer;
        }

        .btn2 {
            background: #eee;
            color: #111;
        }

        .error {
            color: #b00020;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <h2>Agregar alumno</h2>

    <div class="card">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="/alumnos/store">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Apellido</label>
            <input type="text" name="apellido" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" required placeholder="Ej: 7000-0000">

            <div class="row">
                <button class="btn" type="submit">Guardar</button>
                <a class="btn btn2" href="/alumnos">Cancelar</a>
            </div>
        </form>
    </div>

</body>

</html>