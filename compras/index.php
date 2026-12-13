<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<link href="../css/bootstrap.min.css" rel="stylesheet">
	<script src="../js/bootstrap.min.js"></script>
</head>

<body>
	<div class="container">
		<div class="row">
			<h1>
				Administrar compras
			</h1>
		</div>
		<div class="row">
			<h3>
				Lista de compras
			</h3>
		</div>
		<div class="row">
			<table class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>
							proveedor
						</th>
						<th>
							fecha
						</th>
						<th>
							factura
						</th>
						<th>
							total
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					include '../database.php';
					$pdo = Database::connect();
					$sql = 'SELECT * FROM compras NATURAL JOIN proveedores GROUP BY id_compra;';
					foreach ($pdo->query($sql) as $row) {
						echo '<tr>';
						echo '<td>' . $row['nombre'] . '</td>';
						echo '<td>' . $row['fecha'] . '</td>';
						echo '<td>' . $row['factura'] . '</td>';
						echo '<td>' . $row['total'] . '</td>';
						echo '</tr>';
					}
					Database::disconnect();
					?>
				</tbody>
			</table>
		</div>
		<div class="row">
			<a class="btn btn-success" href="create.php">
				Agregar compra
			</a>
		</div>
		<div class="row form-actions">
			<a class="btn" href="../index.php">
				Regresar
			</a>
		</div>
	</div>
</body>

</html>
