<?php
include "conexion.php";

/* GUARDAR */
if (isset($_POST['guardar'])) {
    $conexion->query("
        INSERT INTO proveedor (nombre, empresa, telefono, correo)
        VALUES (
            '{$_POST['nombre']}',
            '{$_POST['empresa']}',
            '{$_POST['telefono']}',
            '{$_POST['correo']}'
        )
    ");
}

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $conexion->query("DELETE FROM proveedor WHERE id_proveedor='{$_GET['eliminar']}'");
}

/* EDITAR */
$editar = false;
if (isset($_GET['editar'])) {
    $editar = true;
    $dato = $conexion->query(
        "SELECT * FROM proveedor WHERE id_proveedor='{$_GET['editar']}'"
    )->fetch_assoc();
}

/* ACTUALIZAR */
if (isset($_POST['actualizar'])) {
    $conexion->query("
        UPDATE proveedor SET
        nombre='{$_POST['nombre']}',
        empresa='{$_POST['empresa']}',
        telefono='{$_POST['telefono']}',
        correo='{$_POST['correo']}'
        WHERE id_proveedor='{$_POST['id']}'
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Proveedores</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Proveedores</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $editar ? $dato['id_proveedor'] : '' ?>">
<input type="text" name="nombre" placeholder="Nombre" value="<?= $editar ? $dato['nombre'] : '' ?>" required>
<input type="text" name="empresa" placeholder="Empresa" value="<?= $editar ? $dato['empresa'] : '' ?>">
<input type="text" name="telefono" placeholder="Teléfono" value="<?= $editar ? $dato['telefono'] : '' ?>">
<input type="email" name="correo" placeholder="Correo" value="<?= $editar ? $dato['correo'] : '' ?>">

<?php if ($editar): ?>
<button name="actualizar">Actualizar</button>
<?php else: ?>
<button name="guardar">Guardar</button>
<?php endif; ?>
<a href="index.html" class="btn-regresar">Regresar</a>
</form>

<table>
<tr>
<th>ID</th><th>Nombre</th><th>Empresa</th><th>Teléfono</th><th>Correo</th><th>Acciones</th>
</tr>
<?php
$datos = $conexion->query("SELECT * FROM proveedor");
while ($p = $datos->fetch_assoc()):
?>
<tr>
<td><?= $p['id_proveedor'] ?></td>
<td><?= $p['nombre'] ?></td>
<td><?= $p['empresa'] ?></td>
<td><?= $p['telefono'] ?></td>
<td><?= $p['correo'] ?></td>
<td>
<a href="?editar=<?= $p['id_proveedor'] ?>">Editar</a>
<a href="?eliminar=<?= $p['id_proveedor'] ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>