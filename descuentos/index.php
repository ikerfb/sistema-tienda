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
				Administrar descuentos
			</h1>
		</div>
		<div class="row">
			<h3>
				Lista de descuentos
			</h3>
		</div>
		<div class="row">
			<table class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>
							producto
						</th>
						<th>
							porcentaje
						</th>
						<th>
							inicio
						</th>
						<th>
							fin
						</th>
						<th>
							opciones
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
					include '../database.php';
					$pdo = Database::connect();
					$sql = 'SELECT * FROM descuentos NATURAL JOIN productos ORDER BY id_producto;';
					foreach ($pdo->query($sql) as $row) {
						echo '<tr>';
						echo '<td>' . $row['nombre'] . '</td>';
						echo '<td>' . $row['porcentaje'] . '</td>';
						echo '<td>' . $row['fecha_inicio'] . '</td>';
						echo '<td>' . $row['fecha_fin'] . '</td>';
						echo '<td style="width: 20%;">';
						echo '<a class="btn btn-success" href="update.php?id=' . $row['id_descuento'] . '">Actualizar</a>';
						echo '&nbsp;';
						echo '<a class="btn btn-danger" href="delete.php?id=' . $row['id_descuento'] . '">Eliminar</a>';
						echo '</td>';
						echo '</tr>';
					}
					Database::disconnect();
					?>
				</tbody>
			</table>
		</div>
		<div class="row">
			<a class="btn btn-success" href="create.php">
				Agregar descuento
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
