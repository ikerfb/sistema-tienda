<?php
require '../database.php';

$idDescuento = null;

if (!empty($_GET['id'])) {
	$idDescuento = $_REQUEST['id'];
}

if ($idDescuento == null) {
	header("Location: index.php");
}

if (!empty($_POST)) {
	$idDescuentoError = null;
	$idProductoError = null;
	$porcentajeError = null;
	$fechaInicioError = null;
	$fechaFinError = null;

	$idDescuento = $_POST['idDescuento'];
	$idProducto = $_POST['idProducto'];
	$porcentaje = $_POST['porcentaje'];
	$fechaInicio = $_POST['fechaInicio'];
	$fechaFin = $_POST['fechaFin'];

	$valid = true;

	if (empty($idProducto)) {
		$idProductoError = 'Selecciona un producto';
		$valid = false;
	}

	if (empty($porcentaje) || $porcentaje <= 0) {
		$porcentajeError = 'Escribe un porcentaje mayor a 0';
		$valid = false;
	}

	if (empty($fechaInicio)) {
		$fechaInicioError = 'Escribe una fecha inicio';
		$valid = false;
	}

	if (empty($fechaFin)) {
		$fechaFinError = 'Escribe una fecha fin';
		$valid = false;
	} else {
		if ($fechaFin <= $fechaInicio) {
			$fechaInicioError = 'Escribe una fecha inicio menor a la fecha fin';
			$fechaFinError = 'Escribe una fecha fin mayor a la fecha inicio';
			$valid = false;
		}
	}

	if ($valid) {
		$pdo = Database::connect();
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$pdo->beginTransaction();
		try {
			$sql = "UPDATE descuentos SET id_producto = ?, porcentaje = ?, fecha_inicio = ?, fecha_fin = ? WHERE id_descuento = ?";
			$q = $pdo->prepare($sql);
			$q->execute(array($idProducto, $porcentaje, $fechaInicio, $fechaFin, $idDescuento));
			$pdo->commit();
			Database::disconnect();
			header("Location: index.php");
		} catch (Exception $e) {
			$pdo->rollBack();
			Database::disconnect();
			$porcentajeError = 'Error al actualizar: ' . $e->getMessage();
		}
	}
} else {
	$pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "SELECT * FROM descuentos WHERE id_descuento = ?";
	$q = $pdo->prepare($sql);
	$q->execute(array($idDescuento));
	$data = $q->fetch(PDO::FETCH_ASSOC);
	$idDescuento = $data['id_descuento'];
	$idProducto = $data['id_producto'];
	$porcentaje = $data['porcentaje'];
	$fechaInicio = $data['fecha_inicio'];
	$fechaFin = $data['fecha_fin'];
	Database::disconnect();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<script src="../js/bootstrap.min.js"></script>
</head>
<body>
	<div class="container">
		<div class="span10 offset1">
			<div class="row"><h1>Administrar descuentos [actualizar]</h1></div>
			<div class="row"><h3>Actualizar datos de un descuento</h3></div>
			<form class="row form-horizontal" action="update.php?id=<?php echo $idDescuento ?>" method="post">
				<div class="control-group <?php echo !empty($idDescuentoError) ? 'error' : ''; ?>">
					<label class="control-label">id descuento</label>
					<div class="controls">
						<input name="idDescuento" type="text" readonly placeholder="id descuento" value="<?php echo isset($idDescuento) ? $idDescuento : ''; ?>">
						<?php if (!empty($idDescuentoError)): ?>
							<span class="help-inline"><?php echo $idDescuentoError; ?></span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($idProductoError) ? 'error' : ''; ?>">
					<label class="control-label">producto</label>
					<div class="controls">
						<select name="idProducto">
							<option value="">Selecciona un producto</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM productos';
							foreach ($pdo->query($query) as $row) {
								$selected = ($row['id_producto'] == $idProducto) ? 'selected' : '';
								echo "<option value='" . $row['id_producto'] . "' $selected>" . $row['nombre'] . "</option>";
							}
							Database::disconnect();
							?>
						</select>
						<?php if (!empty($idProductoError)): ?>
							<span class="help-inline"><?php echo $idProductoError; ?></span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($porcentajeError) ? 'error' : ''; ?>">
					<label class="control-label">porcentaje</label>
					<div class="controls">
						<input name="porcentaje" type="number" placeholder="porcentaje" value="<?php echo isset($porcentaje) ? $porcentaje : ''; ?>">
						<?php if (!empty($porcentajeError)): ?>
							<span class="help-inline"><?php echo $porcentajeError; ?></span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($fechaInicioError) ? 'error' : ''; ?>">
					<label class="control-label">fecha inicio</label>
					<div class="controls">
						<input name="fechaInicio" type="date" value="<?php echo isset($fechaInicio) ? $fechaInicio : ''; ?>">
						<?php if (!empty($fechaInicioError)): ?>
							<span class="help-inline"><?php echo $fechaInicioError; ?></span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($fechaFinError) ? 'error' : ''; ?>">
					<label class="control-label">fecha fin</label>
					<div class="controls">
						<input name="fechaFin" type="date" value="<?php echo isset($fechaFin) ? $fechaFin : ''; ?>">
						<?php if (!empty($fechaFinError)): ?>
							<span class="help-inline"><?php echo $fechaFinError; ?></span>
						<?php endif; ?>
					</div>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-success">Actualizar</button>
					<a class="btn" href="index.php">Regresar</a>
				</div>
			</form>
		</div>
	</div>
</body>
</html>