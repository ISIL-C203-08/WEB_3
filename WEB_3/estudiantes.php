<?php 
session_start(); include 'php/conexion.php'; 
// Lógica para eliminar
if(isset($_GET['eliminar'])){ 
    mysqli_query($conexion, "DELETE FROM estudiantes WHERE id = ".$_GET['eliminar']); 
    header("Location: estudiantes.php"); 
}
// Lógica para guardar
if(isset($_POST['btn_guardar'])){ 
    $cod = $_POST['codigo']; $nom = $_POST['nombre']; $ape = $_POST['apellidos']; $car = $_POST['carrera']; $tel = $_POST['telefono'];
    mysqli_query($conexion, "INSERT INTO estudiantes (codigo, nombre, apellidos, carrera, telefono) VALUES ('$cod', '$nom', '$ape', '$car', '$tel')"); 
    header("Location: estudiantes.php"); 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="body-dashboard">
    <div class="container mt-5">
        <div class="card shadow">
            <h3>Gestión de Estudiantes</h3>
            <div class="d-flex justify-content-between mb-4 mt-3">
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formNuevo">+ Nuevo</button>
                <input type="text" id="buscador" class="form-control w-25" placeholder="Buscar...">
            </div>
            
            <div id="formNuevo" class="collapse mb-4 p-3 bg-light rounded">
                <form method="POST" class="row g-2">
                    <div class="col-md-2"><input type="text" name="codigo" class="form-control" placeholder="Código" required></div>
                    <div class="col-md-3"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                    <div class="col-md-3"><input type="text" name="apellidos" class="form-control" placeholder="Apellidos" required></div>
                    <div class="col-md-2"><input type="text" name="carrera" class="form-control" placeholder="Carrera" required></div>
                    <div class="col-md-2"><input type="text" name="telefono" class="form-control" placeholder="Teléfono" required></div>
                    <button type="submit" name="btn_guardar" class="btn btn-primary mt-2 w-100">Guardar</button>
                </form>
            </div>
            
            <table class="table table-hover">
                <thead><tr><th>Código</th><th>Nombre</th><th>Carrera</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conexion, "SELECT * FROM estudiantes");
                    while($f = mysqli_fetch_assoc($res)) {
                        echo "<tr><td>{$f['codigo']}</td><td>{$f['nombre']}</td><td>{$f['carrera']}</td>
                        <td><a href='?eliminar={$f['id']}' class='btn btn-danger btn-sm'>Eliminar</a></td></tr>";
                    } ?>
                </tbody>
            </table>
            <a href="dashboard.php" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/funciones.js"></script>
</body>
</html>