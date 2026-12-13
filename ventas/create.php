<?php
require '../database.php';

if (!empty($_POST)) {
	// keep track validation errors
	$idProductoError = null;
	$cantidadError = null;
	$clienteError = null;
	$idCajaError = null;

	// keep track post values
	$idProducto = $_POST['idProducto'];
	$cantidad = $_POST['cantidad'];
	$cliente = $_POST['cliente'];
	$idCaja = $_POST['idCaja'];

	// validate input
	$valid = true;

	if (empty($idProducto)) {
		$idProductoError = 'Selecciona un producto';
		$valid = false;
	}

	if (empty($cantidad)) {
		$cantidadError = 'Escribe una cantidad';
		$valid = false;
	}

	if (empty($cliente)) {
		$clienteError = 'Escribe un nombre';
		$valid = false;
	}

	if (empty($idCaja)) {
		$idCajaError = 'Selecciona una caja';
		$valid = false;
	}

	// insert data
	if ($valid) {
		$pdo = Database::connect();
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		// Verificar stock antes de proceder
		$sql = 'SELECT * FROM productos WHERE id_producto = ?;';
		$q = $pdo->prepare($sql);
		$q->execute(array($idProducto));
		$productoDB = $q->fetch(PDO::FETCH_ASSOC);

		if ($productoDB['stock'] < $cantidad) {
			$cantidadError = 'Stock insuficiente. Disponible: ' . $productoDB['stock'];
			$valid = false;
			Database::disconnect();
		} else {
			$pdo->beginTransaction();
			try {
				// Obtener o crear cliente
				$sql = 'SELECT id_cliente FROM clientes WHERE nombre = ?;';
				$q = $pdo->prepare($sql);
				$q->execute(array($cliente));
				$clienteDB = $q->fetch(PDO::FETCH_ASSOC);
				if ($clienteDB) {
					$idCliente = $clienteDB['id_cliente'];
				} else {
					$sql = 'INSERT INTO clientes (nombre) VALUES (?);';
					$q = $pdo->prepare($sql);
					$q->execute(array($cliente));
					$idCliente = $pdo->lastInsertId();
				}

				// Actualizar stock
				$stockNew = $productoDB['stock'] - $cantidad;
				$sql = 'UPDATE productos SET stock = ? WHERE id_producto = ?;';
				$q = $pdo->prepare($sql);
				$q->execute(array($stockNew, $idProducto));

				// Registrar venta
				$fecha = date('Y-m-d');
				$sql = 'INSERT INTO ventas (id_cliente, id_caja, fecha) VALUES (?, ?, ?);';
				$q = $pdo->prepare($sql);
				$q->execute(array($idCliente, $idCaja, $fecha));
				$idVenta = $pdo->lastInsertId();

				// Buscar descuento vigente
				$precio = $productoDB['precio_venta'];
				$sql = 'SELECT porcentaje FROM descuentos WHERE id_producto = ? AND CURDATE() BETWEEN fecha_inicio AND fecha_fin;';
				$q = $pdo->prepare($sql);
				$q->execute(array($idProducto));
				$resDescuento = $q->fetch(PDO::FETCH_ASSOC);
				$descuento = $resDescuento ? $resDescuento['porcentaje'] : 0;

				// Registrar detalle
				$sql = 'INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio, descuento) VALUES (?, ?, ?, ?, ?)';
				$q = $pdo->prepare($sql);
				$q->execute(array($idVenta, $idProducto, $cantidad, $precio, $descuento));

				$pdo->commit();
				Database::disconnect();
				header('Location: index.php');

			} catch (Exception $e) {
				$pdo->rollBack();
				Database::disconnect();
				$cantidadError = 'Error en la venta: ' . $e->getMessage();
			}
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
					Administrar ventas [agregar]
				</h1>
			</div>
			<div class="row">
				<h3>
					Agregar una venta
				</h3>
			</div>
			<form class="row form-horizontal" action="create.php" method="post">
				<div class="control-group <?php echo !empty($idProductoError) ? 'error' : ''; ?>">
					<label class="control-label">
						producto
					</label>
					<div class="controls">
						<select name="idProducto">
							<option value="">
								Selecciona un producto
							</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM productos;';
							foreach ($pdo->query($query) as $row) {
								$selected = (isset($idProducto) && $idProducto == $row['id_producto']) ? 'selected' : '';
                                echo "<option value='" . $row['id_producto'] . "' $selected>";
								echo $row['nombre'] . '&nbsp' . '[' . $row['precio_venta'] . ']';
								$sql = 'SELECT * FROM descuentos WHERE id_producto = ? AND CURDATE() BETWEEN fecha_inicio AND fecha_fin;';
								$q = $pdo->prepare($sql);
								$q->execute(array($row['id_producto']));
								$descuento = $q->fetch(PDO::FETCH_ASSOC);
								if ($descuento) {
									echo '&nbsp' . '{-' . $descuento['porcentaje'] . '%}';
								}
								echo '</option>';
							}
							Database::disconnect();
							?>
						</select>
						<?php if (!empty($idProductoError)): ?>
							<span class="help-inline">
								<?php echo $idProductoError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($cantidadError) ? 'error' : ''; ?>">
					<label class="control-label">
						cantidad
					</label>
					<div class="controls">
						<input name="cantidad" type="number" placeholder="cantidad" value="<?php echo isset($cantidad) ? $cantidad : ''; ?>">
						<?php if (!empty($cantidadError)): ?>
							<span class="help-inline">
								<?php echo $cantidadError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($clienteError) ? 'error' : ''; ?>">
					<label class="control-label">
						cliente
					</label>
					<div class="controls">
						<input name="cliente" type="text" placeholder="cliente" value="<?php echo isset($cliente) ? $cliente : ''; ?>">
						<?php if (!empty($clienteError)): ?>
							<span class="help-inline">
								<?php echo $clienteError; ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
				<div class="control-group <?php echo !empty($cajaError) ? 'error' : ''; ?>">
					<label class="control-label">
						caja
					</label>
					<div class="controls">
						<select name="idCaja">
							<option value="">
								Selecciona una caja
							</option>
							<?php
							$pdo = Database::connect();
							$query = 'SELECT * FROM cajas';
							foreach ($pdo->query($query) as $row) {
								$selected = (isset($idCaja) && $idCaja == $row['id_caja']) ? 'selected' : '';
                                echo "<option value='" . $row['id_caja'] . "' $selected>" . $row['numero'] . '</option>';
							}
							Database::disconnect();
							?>
						</select>
						<?php if (!empty($cajaError)): ?>
							<span class="help-inline">
								<?php echo $cajaError; ?>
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