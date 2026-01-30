<?php
include "conexion.php";

if (isset($_POST['guardar'])) {
    $conexion->query("
        INSERT INTO cliente (nombre, apellidos, telefono, correo, direccion, fecha_registro)
        VALUES (
            '{$_POST['nombre']}',
            '{$_POST['apellidos']}',
            '{$_POST['telefono']}',
            '{$_POST['correo']}',
            '{$_POST['direccion']}',
            '{$_POST['fecha_registro']}'
        )
    ");
}

if (isset($_GET['eliminar'])) {
    $conexion->query("DELETE FROM cliente WHERE id_cliente='{$_GET['eliminar']}'");
}

$editar = false;
if (isset($_GET['editar'])) {
    $editar = true;
    $dato = $conexion->query(
        "SELECT * FROM cliente WHERE id_cliente='{$_GET['editar']}'"
    )->fetch_assoc();
}

if (isset($_POST['actualizar'])) {
    $conexion->query("
        UPDATE cliente SET
        nombre='{$_POST['nombre']}',
        apellidos='{$_POST['apellidos']}',
        telefono='{$_POST['telefono']}',
        correo='{$_POST['correo']}',
        direccion='{$_POST['direccion']}',
        fecha_registro='{$_POST['fecha_registro']}'
        WHERE id_cliente='{$_POST['id']}'
    ");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Clientes</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Clientes</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $editar ? $dato['id_cliente'] : '' ?>">

<input type="text" name="nombre" placeholder="Nombre"
value="<?= $editar ? $dato['nombre'] : '' ?>" required>

<input type="text" name="apellidos" placeholder="Apellidos"
value="<?= $editar ? $dato['apellidos'] : '' ?>">

<input type="text" name="telefono" placeholder="Teléfono"
value="<?= $editar ? $dato['telefono'] : '' ?>">

<input type="email" name="correo" placeholder="Correo"
value="<?= $editar ? $dato['correo'] : '' ?>">

<input type="text" name="direccion" placeholder="Dirección"
value="<?= $editar ? $dato['direccion'] : '' ?>">

<!-- FECHA REGISTRO CON OPCIONES DE FECHA -->
<input type="date" name="fecha_registro"
value="<?= $editar ? $dato['fecha_registro'] : '' ?>">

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
<th>Apellidos</th>
<th>Teléfono</th>
<th>Correo</th>
<th>Dirección</th>
<th>Fecha de registro</th>
<th>Acciones</th>
</tr>

<?php
$datos = $conexion->query("SELECT * FROM cliente");
while ($c = $datos->fetch_assoc()):
?>
<tr>
<td><?= $c['id_cliente'] ?></td>
<td><?= $c['nombre'] ?></td>
<td><?= $c['apellidos'] ?></td>
<td><?= $c['telefono'] ?></td>
<td><?= $c['correo'] ?></td>
<td><?= $c['direccion'] ?></td>
<td><?= $c['fecha_registro'] ?></td>
<td>
<a href="?editar=<?= $c['id_cliente'] ?>">Editar</a>
<a href="?eliminar=<?= $c['id_cliente'] ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
