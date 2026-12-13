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
				Administrar inventario
			</h1>
		</div>
		<div class="row">
			<h3>
				Lista de productos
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
							categoria
						</th>
						<th>
							precio
						</th>
						<th>
							stock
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
					$sql =
						'SELECT
							productos.id_producto,
							productos.nombre AS nombre_producto,
							categorias.nombre AS nombre_categoria,
							productos.precio_venta,
							productos.stock
						FROM productos
						JOIN categorias USING (id_categoria);';
					foreach ($pdo->query($sql) as $row) {
						echo '<tr>';
						echo '<td>' . $row['nombre_producto'] . '</td>';
						echo '<td>' . $row['nombre_categoria'] . '</td>';
						echo '<td>' . $row['precio_venta'] . '</td>';
						echo '<td>' . $row['stock'] . '</td>';
						echo '<td style="width: 0%">';
						echo '<a class="btn btn-danger" href="delete.php?id=' . $row['id_producto'] . '">Eliminar</a>';
						echo '</td>';
						echo '</tr>';
					}
					Database::disconnect();
					?>
				</tbody>
			</table>
		</div>
		<div class="row form-actions">
			<a class="btn" href="../index.php">
				Regresar
			</a>
		</div>
	</div>
</body>

</html>
