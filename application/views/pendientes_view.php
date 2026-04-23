<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pendientes</title>
</head>
<body>
    <h1>Cargar Pendientes</h1>
    <?php echo form_open('pendientes/guardar'); ?>
        <input type="date" name="fecha" required><br><br>
        <textarea name="pendiente" placeholder="Descripción del pendiente" required></textarea><br><br>
        <input type="text" name="dni" placeholder="DNI" required><br><br>
        <button type="submit">Guardar</button>
    <?php echo form_close(); ?>

    <hr>
    <h1>Buscar por DNI</h1>
    <?php echo form_open('pendientes/buscar'); ?>
        <input type="text" name="buscar_dni" placeholder="Ingrese DNI" required>
        <button type="submit">Ver</button>
    <?php echo form_close(); ?>

    <?php if(isset($pendientes)): ?>
    <table border="1">
        <tr>
            <th>Fecha</th>
            <th>Pendiente</th>
            <th>Acción</th>
        </tr>
        <?php foreach($pendientes as $p): ?>
        <tr>
            <td><?= $p->fecha ?></td>
            <td><?= html_escape($p->pendiente) ?></td>
            <td><a href="<?= site_url('pendientes/eliminar/'.$p->id) ?>">Eliminar</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</body>
</html>