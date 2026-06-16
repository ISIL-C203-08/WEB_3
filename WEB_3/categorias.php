<?php 
session_start(); include 'php/conexion.php';
if(isset($_GET['eliminar'])){ mysqli_query($conexion, "DELETE FROM categorias WHERE id = ".$_GET['eliminar']); header("Location: categorias.php"); }
if(isset($_POST['btn_guardar'])){
    $c = $_POST['codigo']; $ca = $_POST['categoria']; $d = $_POST['descripcion'];
    mysqli_query($conexion, "INSERT INTO categorias (codigo, categoria, descripcion) VALUES ('$c', '$ca', '$d')");
    header("Location: categorias.php");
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
            <h3>Gestión de Categorías</h3>
            <div class="d-flex justify-content-between mb-4 mt-3">
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formMantenimiento">+ Nuevo</button>
                <input type="text" id="buscador" class="form-control w-25" placeholder="Buscar...">
            </div>
            <div id="formMantenimiento" class="collapse mb-4 p-3 bg-light rounded">
                <form method="POST" class="row g-2">
                    <div class="col-md-2"><input type="text" name="codigo" class="form-control" placeholder="Código" required></div>
                    <div class="col-md-5"><input type="text" name="categoria" class="form-control" placeholder="Categoría" required></div>
                    <div class="col-md-5"><input type="text" name="descripcion" class="form-control" placeholder="Descripción" required></div>
                    <button type="submit" name="btn_guardar" class="btn btn-primary mt-2">Guardar</button>
                </form>
            </div>
            <table class="table table-hover">
                <thead><tr><th>Código</th><th>Categoría</th><th>Descripción</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php $res = mysqli_query($conexion, "SELECT * FROM categorias");
                    while($f = mysqli_fetch_assoc($res)) {
                        echo "<tr><td>{$f['codigo']}</td><td>{$f['categoria']}</td><td>{$f['descripcion']}</td>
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