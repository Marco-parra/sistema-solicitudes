<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

?>

<?php
$conn = new mysqli("localhost", "root", "", "formulario");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM solicitudes ORDER BY fecha DESC");

$total = $conn->query("SELECT COUNT(*) as total FROM solicitudes")->fetch_assoc()['total'];

$pendientes = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='Pendiente'")->fetch_assoc()['total'];

$aprobados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='Aprobado'")->fetch_assoc()['total'];

$rechazados = $conn->query("SELECT COUNT(*) as total FROM solicitudes WHERE estado='Rechazado'")->fetch_assoc()['total'];
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Asesor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f6f9;
    }

    .navbar {
        background: linear-gradient(90deg, #1f3c88, #3b5998);
    }

    .card {
        border-radius: 12px;
    }

    .table th {
        background-color: #1f3c88;
        color: white;
    }

    .btn-aprobar {
        background-color: #28a745;
        color: white;
    }

    .btn-rechazar {
        background-color: #dc3545;
        color: white;
    }
</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
    <div class="container-fluid">

        <!-- Izquierda -->
        <span class="navbar-brand">
            🧑‍💻 Panel del Asesor
        </span>

        <!-- Derecha -->
        <div class="d-flex">
            <a href="logout.php" class="btn btn-light btn-sm">
                Cerrar sesión
            </a>
        </div>

    </div>
</nav>

<div class="container mt-4">

<div class="row mb-4 text-center">

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h5>📊 Total</h5>
            <h3><?php echo $total; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h5>🟡 Pendientes</h5>
            <h3 class="text-warning"><?php echo $pendientes; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h5>🟢 Aprobadas</h5>
            <h3 class="text-success"><?php echo $aprobados; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h5>🔴 Rechazadas</h5>
            <h3 class="text-danger"><?php echo $rechazados; ?></h3>
        </div>
    </div>

</div>

    <div class="card shadow p-4">

        <h4 class="mb-4">📋 Solicitudes recibidas</h4>
<input type="text" id="buscador" class="form-control mb-3" placeholder="🔍 Buscar por nombre, correo o teléfono">
        <table class="table table-hover align-middle text-center">

            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()): ?>

                <?php
                $estado = $row['estado'];

                $clase = "badge bg-warning text-dark";

                if ($estado == "Aprobado") {
                    $clase = "badge bg-success";
                } elseif ($estado == "Rechazado") {
                    $clase = "badge bg-danger";
                }
                ?>

                <tr>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['telefono']; ?></td>
                    <td><?php echo $row['correo']; ?></td>
                    <td><?php echo $row['fecha']; ?></td>

                    <td>
                        <span class="<?php echo $clase; ?>">
                            <?php echo $estado; ?>
                        </span>
                    </td>

                    <td>
                        <form method="POST" action="actualizar_estado.php" style="display:inline;">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" name="estado" value="Aprobado">
    <button class="btn btn-aprobar btn-sm">✔</button>
</form>

<form method="POST" action="actualizar_estado.php" style="display:inline;">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" name="estado" value="Rechazado">
    <button class="btn btn-rechazar btn-sm">✖</button>
</form>
                    </td>
                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>
<script>
document.getElementById("buscador").addEventListener("keyup", function() {
    let filtro = this.value.toLowerCase();
    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(function(fila) {
        let texto = fila.textContent.toLowerCase();

        if (texto.includes(filtro)) {
            fila.style.display = "";
        } else {
            fila.style.display = "none";
        }
    });
});
</script>
</body>
</html>