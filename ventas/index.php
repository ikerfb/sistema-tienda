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
				Administrar ventas
			</h1>
		</div>
		<div class="row">
			<h3>
				Lista de ventas
			</h3>
		</div>
		<div class="row">
			<table class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>
							id
						</th>
						<th>
							cliente
						</th>
						<th>
							caja
						</th>
						<th>
							fecha
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					include '../database.php';
					$pdo = Database::connect();
					$sql = 'SELECT * FROM ventas NATURAL JOIN clientes NATURAL JOIN cajas ORDER BY id_venta;;';
					foreach ($pdo->query($sql) as $row) {
						echo '<tr>';
						echo '<td>' . $row['id_venta'] . '</td>';
						echo '<td>' . $row['nombre'] . '</td>';
						echo '<td>' . $row['numero'] . '</td>';
						echo '<td>' . $row['fecha'] . '</td>';
						echo '</tr>';
					}
					Database::disconnect();
					?>
				</tbody>
			</table>
		</div>
		<div class="row">
			<a class="btn btn-success" href="create.php">
				Agregar venta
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
