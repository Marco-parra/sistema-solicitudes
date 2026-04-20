<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "formulario");

$id = $_POST['id'];
$estado = $_POST['estado'];

// Consulta segura
$stmt = $conn->prepare("UPDATE solicitudes SET estado=? WHERE id=?");
$stmt->bind_param("si", $estado, $id);

if ($stmt->execute()) {
    header("Location: asesor.php");
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>