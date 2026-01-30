<?php
include "conexion.php";

if (isset($_POST['guardar'])) {
    $conexion->query("
        INSERT INTO empleado (nombre, apellidos, puesto, telefono, salario)
        VALUES (
            '{$_POST['nombre']}',
            '{$_POST['apellidos']}',
            '{$_POST['puesto']}',
            '{$_POST['telefono']}',
            '{$_POST['salario']}'
        )
    ");
}

if (isset($_GET['eliminar'])) {
    $conexion->query("DELETE FROM empleado WHERE id_empleado='{$_GET['eliminar']}'");
}

$editar = false;
if (isset($_GET['editar'])) {
    $editar = true;
    $dato = $conexion->query(
        "SELECT * FROM empleado WHERE id_empleado='{$_GET['editar']}'"
    )->fetch_assoc();
}

if (isset($_POST['actualizar'])) {
    $conexion->query("
        UPDATE empleado SET
        nombre='{$_POST['nombre']}',
        apellidos='{$_POST['apellidos']}',
        puesto='{$_POST['puesto']}',
        telefono='{$_POST['telefono']}',
        salario='{$_POST['salario']}'
        WHERE id_empleado='{$_POST['id']}'
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Empleados</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Empleados</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $editar ? $dato['id_empleado'] : '' ?>">

<input type="text" name="nombre" placeholder="Nombre"
value="<?= $editar ? $dato['nombre'] : '' ?>" required>

<input type="text" name="apellidos" placeholder="Apellidos"
value="<?= $editar ? $dato['apellidos'] : '' ?>">

<input type="text" name="puesto" placeholder="Puesto"
value="<?= $editar ? $dato['puesto'] : '' ?>">

<input type="text" name="telefono" placeholder="Teléfono"
value="<?= $editar ? $dato['telefono'] : '' ?>">

<input type="number" step="0.01" name="salario" placeholder="Salario"
value="<?= $editar ? $dato['salario'] : '' ?>">

<?php if ($editar): ?>
<button name="actualizar">Actualizar</button>
<?php else: ?>
<button name="guardar">Guardar</button>
<?php endif; ?>

<a href="index.html" class="btn-regresar">Regresar</a>
</form>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Puesto</th>
<th>Teléfono</th>
<th>Salario</th>
<th>Acciones</th>
</tr>

<?php
$datos = $conexion->query("SELECT * FROM empleado");
while ($e = $datos->fetch_assoc()):
?>
<tr>
<td><?= $e['id_empleado'] ?></td>
<td><?= $e['nombre'] ?> <?= $e['apellidos'] ?></td>
<td><?= $e['puesto'] ?></td>
<td><?= $e['telefono'] ?></td>
<td>$<?= $e['salario'] ?></td>
<td>
<a href="?editar=<?= $e['id_empleado'] ?>">Editar</a>
<a href="?eliminar=<?= $e['id_empleado'] ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
