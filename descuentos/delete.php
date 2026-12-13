<?php
require '../database.php';

$idDescuento = null;

if (!empty($_GET['id'])) {
	$idDescuento = $_REQUEST['id'];
}

if (!empty($_POST)) {
	$idDescuento = $_POST['idDescuento'];

	$pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->beginTransaction();
	try {
		$sql = "DELETE FROM descuentos WHERE id_descuento = ?";
		$q = $pdo->prepare($sql);
		$q->execute(array($idDescuento));
		$pdo->commit();
		Database::disconnect();
		header("Location: index.php");
	} catch (Exception $e) {
		$pdo->rollBack();
		Database::disconnect();
		$errorMsg = 'Error al eliminar: ' . $e->getMessage();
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
			<div class="row"><h1>Administrar descuentos [eliminar]</h1></div>
			<div class="row"><h3>Eliminar un descuento</h3></div>
			<?php if (!empty($errorMsg)): ?>
				<div class="alert alert-error"><?php echo $errorMsg; ?></div>
			<?php endif; ?>
			<form class="row form-horizontal" action="delete.php" method="post">
				<input type="hidden" name="idDescuento" value="<?php echo isset($idDescuento) ? $idDescuento : ''; ?>" />
				<p class="alert alert-error">Estas seguro que quieres eliminar este descuento?</p>
				<div class="form-actions">
					<button type="submit" class="btn btn-danger">Si</button>
					<a class="btn" href="index.php">No</a>
				</div>
			</form>
		</div>
	</div>
</body>
</html>