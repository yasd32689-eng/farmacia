<?php
include "conexion.php";

/* GUARDAR */
if (isset($_POST['guardar'])) {
    $conexion->query("
        INSERT INTO medicamento
        (nombre, principio_activo, presentacion, dosis, precio, fecha_caducidad, id_proveedor, ventas)
        VALUES (
            '{$_POST['nombre']}',
            '{$_POST['principio_activo']}',
            '{$_POST['presentacion']}',
            '{$_POST['dosis']}',
            '{$_POST['precio']}',
            '{$_POST['fecha_caducidad']}',
            '{$_POST['id_proveedor']}',
            '{$_POST['ventas']}'
        )
    ");
}

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $conexion->query("DELETE FROM medicamento WHERE id_medicamento='{$_GET['eliminar']}'");
}

/* EDITAR */
$editar = false;
if (isset($_GET['editar'])) {
    $editar = true;
    $dato = $conexion->query(
        "SELECT * FROM medicamento WHERE id_medicamento='{$_GET['editar']}'"
    )->fetch_assoc();
}

/* ACTUALIZAR */
if (isset($_POST['actualizar'])) {
    $conexion->query("
        UPDATE medicamento SET
        nombre='{$_POST['nombre']}',
        principio_activo='{$_POST['principio_activo']}',
        presentacion='{$_POST['presentacion']}',
        dosis='{$_POST['dosis']}',
        precio='{$_POST['precio']}',
        fecha_caducidad='{$_POST['fecha_caducidad']}',
        id_proveedor='{$_POST['id_proveedor']}',
        ventas='{$_POST['ventas']}'
        WHERE id_medicamento='{$_POST['id']}'
    ");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Medicamentos</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Medicamentos</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $editar ? $dato['id_medicamento'] : '' ?>">

<select name="nombre" required>
<option value="">Seleccione medicamento</option>
<?php
$medicamentos = $conexion->query("SELECT DISTINCT nombre FROM medicamento");
while ($m = $medicamentos->fetch_assoc()):
?>
<option value="<?= $m['nombre'] ?>"
<?= ($editar && $dato['nombre'] == $m['nombre']) ? 'selected' : '' ?>>
<?= $m['nombre'] ?>
</option>
<?php endwhile; ?>
</select>

<input type="text" name="principio_activo" placeholder="Principio activo"
value="<?= $editar ? $dato['principio_activo'] : '' ?>">

<input type="text" name="presentacion" placeholder="Presentación"
value="<?= $editar ? $dato['presentacion'] : '' ?>">

<input type="text" name="dosis" placeholder="Dosis"
value="<?= $editar ? $dato['dosis'] : '' ?>">

<input type="number" step="0.01" name="precio" placeholder="Precio"
value="<?= $editar ? $dato['precio'] : '' ?>">

<input type="date" name="fecha_caducidad"
value="<?= $editar ? $dato['fecha_caducidad'] : '' ?>">

<input type="number" name="ventas" placeholder="Ventas"
value="<?= $editar ? $dato['ventas'] : '0' ?>">

<select name="id_proveedor" required>
<option value="">Seleccione proveedor</option>
<?php
$proveedores = $conexion->query("SELECT * FROM proveedor");
while ($p = $proveedores->fetch_assoc()):
?>
<option value="<?= $p['id_proveedor'] ?>"
<?= ($editar && $dato['id_proveedor'] == $p['id_proveedor']) ? 'selected' : '' ?>>
<?= $p['nombre'] ?>
</option>
<?php endwhile; ?>
</select>

<?php if ($editar): ?>
<button name="actualizar">Actualizar</button>
<?php else: ?>
<button name="guardar">Guardar</button>
<?php endif; ?>

<a href="index.html">Regresar</a>
</form>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Cantidad</th>
<th>Ventas</th>
<th>Quedan</th>
<th>Precio</th>
<th>Total</th>
<th>Fecha</th>
<th>Proveedor</th>
<th>Acciones</th>
</tr>

<?php
$datos = $conexion->query("
    SELECT m.*, p.nombre AS proveedor
    FROM medicamento m
    INNER JOIN proveedor p ON m.id_proveedor = p.id_proveedor
");

while ($m = $datos->fetch_assoc()):
$cantidad = 100; // ← cantidad fija inicial
$quedan = $cantidad - $m['ventas'];
$total = $m['ventas'] * $m['precio'];
?>
<tr>
<td><?= $m['id_medicamento'] ?></td>
<td><?= $m['nombre'] ?></td>
<td><?= $cantidad ?></td>
<td><?= $m['ventas'] ?></td>
<td><?= $quedan ?></td>
<td>$<?= $m['precio'] ?></td>
<td>$<?= $total ?></td>
<td><?= $m['fecha_caducidad'] ?></td>
<td><?= $m['proveedor'] ?></td>
<td>
<a href="?editar=<?= $m['id_medicamento'] ?>">Editar</a>
<a href="?eliminar=<?= $m['id_medicamento'] ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>





