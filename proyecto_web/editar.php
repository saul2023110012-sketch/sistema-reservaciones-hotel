<?php
include 'includes/database.php';

$id = $_GET['id'];

$resultado = $conn->query("SELECT * FROM reservaciones WHERE id = $id");
$reservacion = $resultado->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre_cliente = $_POST['nombre_cliente'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $tipo_habitacion = $_POST['tipo_habitacion'];
    $numero_habitacion = $_POST['numero_habitacion'];
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $numero_huespedes = $_POST['numero_huespedes'];
    $precio_total = $_POST['precio_total'];
    $metodo_pago = $_POST['metodo_pago'];
    $estado_reservacion = $_POST['estado_reservacion'];

    $sql = "UPDATE reservaciones SET 
        nombre_cliente='$nombre_cliente',
        email='$email',
        telefono='$telefono',
        tipo_habitacion='$tipo_habitacion',
        numero_habitacion='$numero_habitacion',
        fecha_entrada='$fecha_entrada',
        fecha_salida='$fecha_salida',
        numero_huespedes='$numero_huespedes',
        precio_total='$precio_total',
        metodo_pago='$metodo_pago',
        estado_reservacion='$estado_reservacion'
        WHERE id=$id";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Reservación</title>

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 600px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .form-group label {
            width: 180px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            flex: 1;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .descripcion {
            font-size: 12px;
            color: gray;
            margin-left: 180px;
            margin-bottom: 12px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #2a5298;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #1e3c72;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Reservación</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nombre Cliente:</label>
            <input type="text" name="nombre_cliente" 
                value="<?php echo $reservacion['nombre_cliente']; ?>" required>
        </div>
        <div class="descripcion">Nombre completo del huésped principal.</div>

        <div class="form-group">
            <label>Correo:</label>
            <input type="email" name="email" 
                value="<?php echo $reservacion['email']; ?>" required>
        </div>

        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono" 
                value="<?php echo $reservacion['telefono']; ?>">
        </div>

        <div class="form-group">
            <label>Tipo Habitación:</label>
            <select name="tipo_habitacion">
                <option <?php if($reservacion['tipo_habitacion']=="Individual") echo "selected"; ?>>Individual</option>
                <option <?php if($reservacion['tipo_habitacion']=="Doble") echo "selected"; ?>>Doble</option>
                <option <?php if($reservacion['tipo_habitacion']=="Suite") echo "selected"; ?>>Suite</option>
            </select>
        </div>

        <div class="form-group">
            <label>Número Habitación:</label>
            <input type="number" name="numero_habitacion" 
                value="<?php echo $reservacion['numero_habitacion']; ?>">
        </div>

        <div class="form-group">
            <label>Fecha Entrada:</label>
            <input type="date" name="fecha_entrada" 
                value="<?php echo $reservacion['fecha_entrada']; ?>">
        </div>

        <div class="form-group">
            <label>Fecha Salida:</label>
            <input type="date" name="fecha_salida" 
                value="<?php echo $reservacion['fecha_salida']; ?>">
        </div>

        <div class="form-group">
            <label>Número Huéspedes:</label>
            <input type="number" name="numero_huespedes" 
                value="<?php echo $reservacion['numero_huespedes']; ?>">
        </div>

        <div class="form-group">
            <label>Precio Total:</label>
            <input type="number" step="0.01" name="precio_total" 
                value="<?php echo $reservacion['precio_total']; ?>">
        </div>

        <div class="form-group">
            <label>Método Pago:</label>
            <select name="metodo_pago">
                <option <?php if($reservacion['metodo_pago']=="Tarjeta") echo "selected"; ?>>Tarjeta</option>
                <option <?php if($reservacion['metodo_pago']=="Efectivo") echo "selected"; ?>>Efectivo</option>
                <option <?php if($reservacion['metodo_pago']=="Transferencia") echo "selected"; ?>>Transferencia</option>
            </select>
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado_reservacion">
                <option <?php if($reservacion['estado_reservacion']=="Pendiente") echo "selected"; ?>>Pendiente</option>
                <option <?php if($reservacion['estado_reservacion']=="Confirmada") echo "selected"; ?>>Confirmada</option>
                <option <?php if($reservacion['estado_reservacion']=="Cancelada") echo "selected"; ?>>Cancelada</option>
            </select>
        </div>

        <button type="submit">Actualizar Reservación</button>

    </form>
</div>

</body>
</html>