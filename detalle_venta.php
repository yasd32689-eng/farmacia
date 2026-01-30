<?php
include "conexion.php";

/* ===== FUNCIÓN RECALCULAR TOTAL DE LA VENTA ===== */
function recalcularTotal($conexion, $id_venta) {

    $suma = $conexion->query("
        SELECT SUM(subtotal) AS total
        FROM detalle_venta
        WHERE id_venta = $id_venta
    ");
    $total = $suma->fetch_assoc()['total'] ?? 0;

    $desc = $conexion->query("
        SELECT descuento FROM venta WHERE id_venta = $id_venta
    ");
    $descuento = $desc->fetch_assoc()['descuento'] ?? 0;

    $total_final = $total - ($total * $descuento / 100);

    $conexion->query("
        UPDATE venta SET total = $total_final
        WHERE id_venta = $id_venta
    ");
}

/* ================= GUARDAR ================= */
if (isset($_POST['guardar'])) {

    $cantidad = intval($_POST['cantidad']);
    $precio   = floatval($_POST['precio_unitario']);
    $subtotal = $cantidad * $precio;

    $conexion->query("
        INSERT INTO detalle_venta
        (id_venta, id_medicamento, cantidad, precio_unitario, subtotal)
        VALUES (
            '{$_POST['id_venta']}',
            '{$_POST['id_medicamento']}',
            '$cantidad',
            '$precio',
            '$subtotal'
        )
    ");

    recalcularTotal($conexion, $_POST['id_venta']);
    header("Location: detalle_venta.php");
    exit;
}

/* ================= ELIMINAR ================= */
if (isset($_GET['eliminar'])) {

    $id = $_GET['eliminar'];

    $venta = $conexion->query("
        SELECT id_venta FROM detalle_venta WHERE id_detalle = $id
    ")->fetch_assoc()['id_venta'];

    $conexion->query("DELETE FROM detalle_venta WHERE id_detalle = $id");
    recalcularTotal($conexion, $venta);

    header("Location: detalle_venta.php");
    exit;
}

/* ================= EDITAR ================= */
$editando = false;
if (isset($_GET['editar'])) {
    $editando = true;
    $editar = $conexion->query("SELECT * FROM detalle_venta WHERE id_detalle={$_GET['editar']}");
    $dato = $editar->fetch_assoc();
}

/* ================= ACTUALIZAR ================= */
if (isset($_POST['actualizar'])) {

    $cantidad = intval($_POST['cantidad']);
    $precio   = floatval($_POST['precio_unitario']);
    $subtotal = $cantidad * $precio;

    $conexion->query("
        UPDATE detalle_venta SET
            id_venta='{$_POST['id_venta']}',
            id_medicamento='{$_POST['id_medicamento']}',
            cantidad='$cantidad',
            precio_unitario='$precio',
            subtotal='$subtotal'
        WHERE id_detalle={$_POST['id_detalle']}
    ");

    recalcularTotal($conexion, $_POST['id_venta']);
    header("Location: detalle_venta.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle de Venta</title>

<style>
body { font-family: Arial; background:#eef6f6; }
form {
    background:white; padding:20px; width:420px;
    margin:auto; border-radius:10px;
}
input, select, button {
    width:100%; padding:8px; margin-bottom:10px;
}
button {
    background:teal; color:white; border:none;
}
table {
    width:95%; margin:30px auto;
    border-collapse:collapse; background:white;
}
th, td {
    border:1px solid #ccc; padding:8px; text-align:center;
}
th { background:teal; color:white; }
.editar { color:blue; font-weight:bold; }
.eliminar { color:red; font-weight:bold; }
</style>

<script>
function calcularSubtotal() {
    let cantidad = document.getElementById("cantidad").value;
    let precio = document.getElementById("precio_unitario").value;
    document.getElementById("subtotal").value =
        (cantidad * precio).toFixed(2);
}

function cargarPrecio() {
    let precio = document.getElementById("id_medicamento")
        .selectedOptions[0].dataset.precio;
    document.getElementById("precio_unitario").value = precio;
    calcularSubtotal();
}
</script>
</head>

<body>

<h2 align="center">
<?= $editando ? "Editar Detalle de Venta" : "Registrar Detalle de Venta"; ?>
</h2>

<form method="POST">

<?php if ($editando) { ?>
<input type="hidden" name="id_detalle" value="<?= $dato['id_detalle']; ?>">
<?php } ?>

<select name="id_venta" required>
<option value="">Venta</option>
<?php
$ventas = $conexion->query("SELECT id_venta FROM venta");
while ($v = $ventas->fetch_assoc()) {
    $sel = ($editando && $v['id_venta'] == $dato['id_venta']) ? "selected" : "";
    echo "<option value='{$v['id_venta']}' $sel>Venta #{$v['id_venta']}</option>";
}
?>
</select>

<select name="id_medicamento" id="id_medicamento" onchange="cargarPrecio()" required>
<option value="">Medicamento</option>
<?php
$meds = $conexion->query("SELECT * FROM medicamento");
while ($m = $meds->fetch_assoc()) {
    $sel = ($editando && $m['id_medicamento'] == $dato['id_medicamento']) ? "selected" : "";
    echo "<option value='{$m['id_medicamento']}' data-precio='{$m['precio']}' $sel>{$m['nombre']}</option>";
}
?>
</select>

<input type="number" id="cantidad" name="cantidad"
placeholder="Cantidad" min="1"
onkeyup="calcularSubtotal()" required>

<input type="number" step="0.01" id="precio_unitario" name="precio_unitario"
placeholder="Precio unitario"
onkeyup="calcularSubtotal()" required>

<input type="number" step="0.01" id="subtotal" name="subtotal"
placeholder="Subtotal" readonly>

<button type="submit" name="<?= $editando ? 'actualizar' : 'guardar'; ?>">
<?= $editando ? 'Actualizar' : 'Guardar'; ?>
</button>

<a href="index.html">Regresar</a>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Venta</th>
    <th>Medicamento</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th>Subtotal</th>
    <th>Editar</th>
    <th>Eliminar</th>
</tr>

<?php
$resultado = $conexion->query("
    SELECT dv.*, m.nombre AS medicamento
    FROM detalle_venta dv
    INNER JOIN medicamento m ON dv.id_medicamento = m.id_medicamento
");

while ($row = $resultado->fetch_assoc()) {
?>
<tr>
    <td><?= $row['id_detalle']; ?></td>
    <td><?= $row['id_venta']; ?></td>
    <td><?= $row['medicamento']; ?></td>
    <td><?= $row['cantidad']; ?></td>
    <td>$<?= number_format($row['precio_unitario'],2); ?></td>
    <td>$<?= number_format($row['subtotal'],2); ?></td>

    <td>
        <a class="editar" href="detalle_venta.php?editar=<?= $row['id_detalle']; ?>">
            Editar
        </a>
    </td>

    <td>
        <a class="eliminar"
           href="detalle_venta.php?eliminar=<?= $row['id_detalle']; ?>"
           onclick="return confirm('¿Deseas eliminar este registro?');">
           Eliminar
        </a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
