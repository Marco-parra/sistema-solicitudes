<?php

// Conexión
$conn = new mysqli("localhost", "root", "", "formulario");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Sanitizar datos
$nombre = htmlspecialchars($_POST['nombre']);
$telefono = htmlspecialchars($_POST['telefono']);
$correo = htmlspecialchars($_POST['correo']);

// Insertar de forma segura (prepared statement)
$stmt = $conn->prepare("INSERT INTO solicitudes (nombre, telefono, correo) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $telefono, $correo);

if ($stmt->execute()) {
?>

<!DOCTYPE html>
<html lang='es'>
<head>
<meta charset='UTF-8'>
<title>Confirmación</title>

<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>

<body class='bg-light d-flex justify-content-center align-items-center vh-100'>

<div class='card p-4 shadow text-center'>
    <h3 class='text-success'>✅ Solicitud enviada</h3>
    <p>Tu información fue registrada correctamente.</p>
    <a href='index.php' class='btn btn-primary'>Volver</a>
</div>

</body>
</html>

<?php
} else {
    echo "Error al guardar: " . $conn->error;
}

$conn->close();
?>
