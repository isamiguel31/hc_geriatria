<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Turnos</title>
</head>
<body>
    <h1>Agendar Turno</h1>
    <?php echo form_open('turnos/guardar'); ?>
        <input type="text" name="paciente" placeholder="Nombre del paciente" required><br><br>
        <input type="datetime-local" name="fecha_hora" required><br><br>
        <button type="submit">Guardar Turno</button>
    <?php echo form_close(); ?>

    <hr>
    <h1>Lista de Turnos</h1>
    <table border="1">
        <tr>
            <th>Paciente</th>
            <th>Fecha</th>
            <th>Acción</th>
        </tr>
        <?php if(!empty($turnos)): foreach($turnos as $t): ?>
        <tr>
            <td><?php echo html_escape($t->paciente); ?></td>
            <td><?php echo $t->fecha_hora; ?></td>
            <td>
                <a href="<?php echo site_url('turnos/eliminar/'.$t->id); ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; endif; ?>
    </table>
</body>
</html>