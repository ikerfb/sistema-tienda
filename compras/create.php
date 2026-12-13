<?php
require '../database.php';

if (!empty($_POST)) {
	// keep track validation errors
	$idProveedorError = null;
	$fechaError = null;
	$facturaError = null;
	$totalError = null;

	$idCategoriaError = null;
	$nombreError = null;
	$precioError = null;
	$stockError = null;

	// keep track post values
	$idProveedor = $_POST['idProveedor'];
	$fecha = $_POST['fecha'];
	$factura = $_POST['factura'];
	$total = $_POST['total'];

	$idCategoria = $_POST['idCategoria'];
	$nombre = $_POST['nombre'];
	$precio = $_POST['precio'];
	$stock = $_POST['stock'];

	// validate input
	$valid = true;

	if (empty($idProveedor)) {
		$idProveedorError = 'Selecciona un proveedor';
		$valid = false;
	}

	if (empty($fecha)) {
		$fechaError = 'Selecciona un fecha';
		$valid = false;
	}

	if (empty($factura)) {
		$facturaError = 'Escribe una factura';
		$valid = false;
	}

	if (empty($total) || $total <= 0) {
		$totalError = 'Escribe un total mayor a 0';
		$valid = false;
	}

	if (empty($idCategoria)) {
		$idCategoriaError = 'Selecciona una categoria';
		$valid = false;
	}

	if (empty($nombre)) {
		$nombreError = 'Escribe un nombre';
		$valid = false;
	}

	if (empty($precio) || $precio <= 0) {
		$precioError = 'Escribe un precio mayor a 0';
		$valid = false;
	}

	if (empty($stock) || $stock <= 0) {
		$stockError = 'Escribe un stock mayor a 0';
		$valid = false;
	}

	// insert data
	if ($valid) {
		$pdo = Database::connect();
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$pdo->beginTransaction();
		try {
			$sql = "INSERT INTO compras (id_proveedor, fecha, factura, total) VALUES (?, ?, ?, ?)";
			$q = $pdo->prepare($sql);
			$q->execute(array($idProveedor, $fecha, $factura, $total));

			$sql = 'SELECT * FROM productos WHERE nombre = ?;';
			$q = $pdo->prepare($sql);
			$q->execute(array($nombre));
			$product = $q->fetch(PDO::FETCH_ASSOC);

			if ($product) {
				$stockNew = $stock + $product['stock'];
				$sql = "UPDATE productos SET stock = ? WHERE id_producto = ?";
				$q = $pdo->prepare($sql);
				$q->execute(array($stockNew, $product['id_producto']));
			} else {
				$sql = "INSERT INTO productos (id_categoria, nombre, precio_venta, stock) VALUES (?, ?, ?, ?)";
				$q = $pdo->prepare($sql);
				$q->execute(array($idCategoria, $nombre, $precio, $stock));
			}

			$pdo->commit();
			Database::disconnect();
			header("Location: index.php");

		} catch (Exception $e) {
			$pdo->rollBack();
			Database::disconnect();
			$facturaError = 'Error en la compra: ' . $e->getMessage();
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
			<div class="row">
				<h1>
					Administrar compras [agregar]
				</h1>
			</div>
			<div class="row">
				<h3>
					Agregar una compra
				</h3>
			</div>
			<form class="row form-horizontal" action="create.php" method="post">
				<div class="control-group <?php echo !empty($idProveedorError) ? 'error' : ''; ?>">
					<label class="control-label">
						proveedor
					</label>
					<div class="controls">
						<select name="idProveedor">
							<option value="">
								Selecciona un proveedor
							</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM proveedores;';
							foreach ($pdo->query($query) as $row) {
								$selected = (isset($idProveedor) && $idProveedor == $row['id_proveedor']) ? 'selected' : '';
								echo "<option value='" . $row['id_proveedor'] . "' $selected>" . $row['nombre'] . "</option>";
							}
							Database::disconnect();
							?>
						</select>
						<?php if (!empty($idProveedorError)): ?>
							<span class="help-inline">
								<?php echo $idProveedorError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($fechaError) ? 'error' : ''; ?>">
					<label class="control-label">
						fecha
					</label>
					<div class="controls">
						<input name="fecha" type="date" placeholder="fecha" value="<?php echo isset($fecha) ? $fecha : ''; ?>">
						<?php if (!empty($fechaError)): ?>
							<span class="help-inline">
								<?php echo $fechaError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($facturaError) ? 'error' : ''; ?>">
					<label class="control-label">
						factura
					</label>
					<div class="controls">
						<input name="factura" type="text" placeholder="factura" value="<?php echo isset($factura) ? $factura : ''; ?>">
						<?php if (!empty($facturaError)): ?>
							<span class="help-inline">
								<?php echo $facturaError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($totalError) ? 'error' : ''; ?>">
					<label class="control-label">
						total
					</label>
					<div class="controls">
						<input name="total" type="number" placeholder="total" value="<?php echo isset($total) ? $total : ''; ?>">
						<?php if (!empty($totalError)): ?>
							<span class="help-inline">
								<?php echo $totalError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<hr>
				<div class="control-group <?php echo !empty($idCategoriaError) ? 'error' : ''; ?>">
					<label class="control-label">
						categoria
					</label>
					<div class="controls">
						<select name="idCategoria">
							<option value="">
								Selecciona una categoria
							</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM categorias;';
							foreach ($pdo->query($query) as $row) {
								$selected = (isset($idCategoria) && $idCategoria == $row['id_categoria']) ? 'selected' : '';
								echo "<option value='" . $row['id_categoria'] . "' $selected>" . $row['nombre'] . "</option>";
							}
							Database::disconnect();
							?>
						</select>
						<?php if (!empty($idCategoriaError)): ?>
							<span class="help-inline">
								<?php echo $idCategoriaError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($nombreError) ? 'error' : ''; ?>">
					<label class="control-label">
						nombre producto
					</label>
					<div class="controls">
						<input name="nombre" type="text" placeholder="nombre producto" value="<?php echo isset($nombre) ? $nombre : ''; ?>">
						<?php if (!empty($nombreError)): ?>
							<span class="help-inline">
								<?php echo $nombreError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($precioError) ? 'error' : ''; ?>">
					<label class="control-label">
						precio venta
					</label>
					<div class="controls">
						<input name="precio" type="number" placeholder="precio venta" value="<?php echo isset($precio) ? $precio : ''; ?>">
						<?php if (!empty($precioError)): ?>
							<span class="help-inline">
								<?php echo $precioError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($stockError) ? 'error' : ''; ?>">
					<label class="control-label">
						stock
					</label>
					<div class="controls">
						<input name="stock" type="number" placeholder="stock" value="<?php echo isset($stock) ? $stock : ''; ?>">
						<?php if (!empty($stockError)): ?>
							<span class="help-inline">
								<?php echo $stockError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-success">
						Agregar
					</button>
					<a class="btn" href="index.php">
						Regresar
					</a>
				</div>
			</form>
		</div>
	</div>
</body>

</html>