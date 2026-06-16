<?php 
session_start(); include 'php/conexion.php';
if(isset($_GET['eliminar'])){ mysqli_query($conexion, "DELETE FROM autores WHERE id = ".$_GET['eliminar']); header("Location: autores.php"); }
if(isset($_POST['btn_guardar'])){
    $d = $_POST['dni']; $n = $_POST['nombre']; $nat = $_POST['nacionalidad'];
    mysqli_query($conexion, "INSERT INTO autores (dni, nombre, nacionalidad) VALUES ('$d', '$n', '$nat')");
    header("Location: autores.php");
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
            <h3>Gestión de Autores</h3>
            <div class="d-flex justify-content-between mb-4 mt-3">
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formMantenimiento">+ Nuevo</button>
                <input type="text" id="buscador" class="form-control w-25" placeholder="Buscar...">
            </div>
            <div id="formMantenimiento" class="collapse mb-4 p-3 bg-light rounded">
                <form method="POST" class="row g-2">
                    <div class="col-md-3"><input type="text" name="dni" class="form-control" placeholder="DNI" required></div>
                    <div class="col-md-5"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                    <div class="col-md-2"><input type="text" name="nacionalidad" class="form-control" placeholder="Nacionalidad" required></div>
                    <div class="col-md-2"><button type="submit" name="btn_guardar" class="btn btn-primary w-100">Guardar</button></div>
                </form>
            </div>
            <table class="table table-hover">
                <thead><tr><th>DNI</th><th>Nombre</th><th>Nacionalidad</th><th>Acciones</th></tr></thead>
                
                <tbody>
                    <?php $res = mysqli_query($conexion, "SELECT * FROM autores");
                    while($f = mysqli_fetch_assoc($res)) {
                        echo "<tr><td>{$f['dni']}</td><td>{$f['nombre']}</td><td>{$f['nacionalidad']}</td>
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