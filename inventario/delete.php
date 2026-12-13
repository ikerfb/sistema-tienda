<?php
require '../database.php';

$idProducto = null;

if (!empty($_GET['id'])) {
	$idProducto = $_REQUEST['id'];
}

if (!empty($_POST)) {
	// keep track post values
	$idProducto = $_POST['idProducto'];

	// delete data
	$pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "DELETE FROM productos WHERE id_producto = ?";
	$q = $pdo->prepare($sql);
	$q->execute(array($idProducto));
	Database::disconnect();
	header("Location: index.php");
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
					Administrar inventario [eliminar]
				</h1>
			</div>

			<div class="row">
				<h3>
					Eliminar un producto
				</h3>
			</div>
			<form class="row form-horizontal" action="delete.php" method="post">
				<input type="hidden" name="idProducto" value="<?php echo isset($idProducto) ? $idProducto : ''; ?>" />
				<p class="alert alert-error">
					Estas seguro que quieres eliminar este producto?
				</p>
				<div class="form-actions">
					<button type="submit" class="btn btn-danger">
						Si
					</button>
					<a class="btn" href="index.php">
						No
					</a>
				</div>
			</form>
		</div>
	</div>
</body>

</html>
