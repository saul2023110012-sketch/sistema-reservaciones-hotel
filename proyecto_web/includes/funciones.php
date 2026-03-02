<?php
include 'database.php';

function obtenerReservaciones() {
    global $conn;
    $sql = "SELECT * FROM reservaciones";
    return $conn->query($sql);
}

function insertarReservacion($data) {
    global $conn;
    $sql = "INSERT INTO reservaciones 
    (nombre_cliente, email, telefono, tipo_habitacion, numero_habitacion, fecha_entrada, fecha_salida, numero_huespedes, precio_total, metodo_pago, estado_reservacion)
    VALUES (
        '{$data['nombre_cliente']}',
        '{$data['email']}',
        '{$data['telefono']}',
        '{$data['tipo_habitacion']}',
        {$data['numero_habitacion']},
        '{$data['fecha_entrada']}',
        '{$data['fecha_salida']}',
        {$data['numero_huespedes']},
        {$data['precio_total']},
        '{$data['metodo_pago']}',
        '{$data['estado_reservacion']}'
    )";

    return $conn->query($sql);
}
?>