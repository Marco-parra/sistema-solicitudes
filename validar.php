<?php
session_start();

$conn = new mysqli("localhost", "root", "", "formulario");

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Consulta segura
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario=?");
$stmt->bind_param("s", $usuario);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    // Verificar contraseña segura
    if (password_verify($password, $row['password'])) {

        session_regenerate_id(true); // seguridad extra
        $_SESSION['usuario'] = $usuario;

        header("Location: asesor.php");
        exit();

    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no encontrado";
}

$conn->close();
?>