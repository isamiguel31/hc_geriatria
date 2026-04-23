<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evolución de Pacientes</title>
</head>
<body>

    <h1>Cargar Evolución</h1>

    <?php echo form_open('evolucion/guardar'); ?>

        <div>
            <label>Fecha:</label><br>
            <input type="date" name="fecha" required>
        </div><br>

        <div>
            <label>Descripción de la Evolución:</label><br>
            <textarea name="evolucion" rows="5" cols="40" placeholder="Escriba aquí los detalles..." required></textarea>
        </div><br>

        <div>
            <label>DNI del Paciente:</label><br>
            <input type="text" name="dni" placeholder="Sin puntos ni espacios" required>
        </div><br>

        <button type="submit">Guardar Evolución</button>

    <?php echo form_close(); ?>

    <hr>

    <h1>Consultar Historial</h1>

    <?php echo form_open('evolucion/buscar'); ?>
        <input type="text" name="dni" placeholder="Ingrese DNI a buscar" required>
        <button type="submit">Buscar</button>
    <?php echo form_close(); ?>

    <br>

    <?php if(isset($evoluciones)): ?>
        <h2>Resultados del Paciente</h2>
        
        <?php if(!empty($evoluciones)): ?>
            <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Evolución / Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($evoluciones as $e): ?>
                    <tr>
                        <td><?= $e->id ?></td>
                        <td><?= date('d/m/Y', strtotime($e->fecha)) ?></td>
                        <td><?= nl2br(html_escape($e->evolucion)) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: red;"><b>No se encontraron registros para el DNI ingresado.</b></p>
        <?php endif; ?>

    <?php endif; ?>

</body>
</html>