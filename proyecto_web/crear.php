<?php
include 'includes/database.php';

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

    $sql = "INSERT INTO reservaciones 
    (nombre_cliente, email, telefono, tipo_habitacion, numero_habitacion, fecha_entrada, fecha_salida, numero_huespedes, precio_total, metodo_pago, estado_reservacion)
    VALUES 
    ('$nombre_cliente','$email','$telefono','$tipo_habitacion','$numero_habitacion','$fecha_entrada','$fecha_salida','$numero_huespedes','$precio_total','$metodo_pago','$estado_reservacion')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nueva Reservación</title>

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
    <h2>Nueva Reservación</h2>

    <form method="POST" onsubmit="return validarFormulario()" name="formReservacion">

        <div class="form-group">
            <label>Nombre Cliente:</label>
            <input type="text" name="nombre_cliente" required>
        </div>
        <div class="descripcion">Nombre completo del huésped principal.</div>

        <div class="form-group">
            <label>Correo:</label>
            <input type="email" name="email" required>
        </div>
        <div class="descripcion">Correo electrónico válido para contacto.</div>

        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono">
        </div>
        <div class="descripcion">Número telefónico con lada.</div>

        <div class="form-group">
            <label>Tipo Habitación:</label>
            <select name="tipo_habitacion">
                <option>Individual</option>
                <option>Doble</option>
                <option>Suite</option>
            </select>
        </div>
        <div class="descripcion">Seleccione el tipo de habitación.</div>

        <div class="form-group">
            <label>Número Habitación:</label>
            <input type="number" name="numero_habitacion">
        </div>
        <div class="descripcion">Número asignado a la habitación.</div>

        <div class="form-group">
            <label>Fecha Entrada:</label>
            <input type="date" name="fecha_entrada">
        </div>

        <div class="form-group">
            <label>Fecha Salida:</label>
            <input type="date" name="fecha_salida">
        </div>

        <div class="form-group">
            <label>Número Huéspedes:</label>
            <input type="number" name="numero_huespedes">
        </div>

        <div class="form-group">
            <label>Precio Total:</label>
            <input type="number" step="0.01" name="precio_total">
        </div>

        <div class="form-group">
            <label>Método Pago:</label>
            <select name="metodo_pago">
                <option>Tarjeta</option>
                <option>Efectivo</option>
                <option>Transferencia</option>
            </select>
        </div>

        <div class="form-group">
            <label>Estado:</label>
            <select name="estado_reservacion">
                <option>Pendiente</option>
                <option>Confirmada</option>
                <option>Cancelada</option>
            </select>
        </div>

        <button type="submit">Guardar Reservación</button>

    </form>
</div>

</body>
</html>