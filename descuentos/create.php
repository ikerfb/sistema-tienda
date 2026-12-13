<?php
require '../database.php';

if (!empty($_POST)) {
	$idProductoError = null;
	$porcentajeError = null;
	$fechaInicioError = null;
	$fechaFinError = null;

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
		$fechaInicioError = 'Selecciona una fecha inicio';
		$valid = false;
	}

	if (empty($fechaFin)) {
		$fechaFinError = 'Selecciona una fecha fin';
		$valid = false;
	} else {
		if ($fechaFin <= $fechaInicio) {
			$fechaInicioError = 'Selecciona una fecha inicio menor a la fecha fin';
			$fechaFinError = 'Selecciona una fecha fin mayor a la fecha inicio';
			$valid = false;
		}
	}

	if ($valid) {
		$pdo = Database::connect();
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$pdo->beginTransaction();
		try {
			$sql = "INSERT INTO descuentos (id_producto, porcentaje, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?)";
			$q = $pdo->prepare($sql);
			$q->execute(array($idProducto, $porcentaje, $fechaInicio, $fechaFin));
			$pdo->commit();
			Database::disconnect();
			header("Location: index.php");
		} catch (Exception $e) {
			$pdo->rollBack();
			Database::disconnect();
			$porcentajeError = 'Error al guardar: ' . $e->getMessage();
		}
	}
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
			<div class="row"><h1>Administrar descuentos [agregar]</h1></div>
			<div class="row"><h3>Agregar un descuento</h3></div>
			<form class="row form-horizontal" action="create.php" method="post">
				<div class="control-group <?php echo !empty($idProductoError) ? 'error' : ''; ?>">
					<label class="control-label">producto</label>
					<div class="controls">
						<select name="idProducto">
							<option value="">Selecciona un producto</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM productos';
							foreach ($pdo->query($query) as $row) {
								$selected = (isset($idProducto) && $idProducto == $row['id_producto']) ? 'selected' : '';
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
					<button type="submit" class="btn btn-success">Agregar</button>
					<a class="btn" href="index.php">Regresar</a>
				</div>
			</form>
		</div>
	</div>
</body>
</html>