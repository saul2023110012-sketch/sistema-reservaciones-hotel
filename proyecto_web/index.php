<?php require_once __DIR__ . '/includes/funciones.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reservaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body class="bg-dark text-white">
<div class="alert alert-success text-center">
<h1 class="mb-4 text-center">Lista de Reservaciones</h1>
<a href="crear.php" class="btn btn-primary mb-3">Agregar Nueva Reservacion</a>

<table class="table table-bordered table-striped table-hover">
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Habitación</th>
    <th>Entrada</th>
    <th>Salida</th>
    <th>Acciones</th>
</tr>

<?php 
$result = obtenerReservaciones();
while($row = $result->fetch_assoc()):
?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nombre_cliente'] ?></td>
    <td><?= $row['numero_habitacion'] ?></td>
    <td><?= $row['fecha_entrada'] ?></td>
    <td><?= $row['fecha_salida'] ?></td>
    <td>
        <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
        <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
    </td>
</tr>

<?php endwhile; ?>

</table>
</div>
</body>
</html>