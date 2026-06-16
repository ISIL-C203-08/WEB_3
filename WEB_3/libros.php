<?php 
session_start(); 
include 'php/conexion.php';

// Lógica para eliminar
if(isset($_GET['eliminar'])){ 
    mysqli_query($conexion, "DELETE FROM libros WHERE id = ".$_GET['eliminar']); 
    header("Location: libros.php"); 
    exit();
}

// Lógica para guardar
if(isset($_POST['btn_guardar'])){ 
    $c = $_POST['codigo']; 
    $t = $_POST['titulo']; 
    $a = $_POST['autor']; 
    $e = $_POST['editorial']; 
    $an = $_POST['anio'];
    
    // Usamos 'anio' (sin la ñ) para evitar errores
    $sql = "INSERT INTO libros (codigo, titulo, autor, editorial, anio) VALUES ('$c', '$t', '$a', '$e', '$an')";
    mysqli_query($conexion, $sql);
    header("Location: libros.php");
    exit();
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
            <h3 class="mb-4">Gestión de Libros</h3>
            
            <div class="d-flex justify-content-between mb-4">
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formMantenimiento">+ Nuevo</button>
                <input type="text" id="buscador" class="form-control w-25" placeholder="Buscar...">
            </div>
            
            <div id="formMantenimiento" class="collapse mb-4 p-3 bg-light rounded">
                <form method="POST" class="row g-2">
                    <div class="col-md-2"><input type="text" name="codigo" class="form-control" placeholder="Código" required></div>
                    <div class="col-md-3"><input type="text" name="titulo" class="form-control" placeholder="Título" required></div>
                    <div class="col-md-2"><input type="text" name="autor" class="form-control" placeholder="Autor" required></div>
                    <div class="col-md-2"><input type="text" name="editorial" class="form-control" placeholder="Editorial" required></div>
                    <div class="col-md-1"><input type="number" name="anio" class="form-control" placeholder="Año" required min="1900" max="2100"></div>
                    <div class="col-md-2"><button type="submit" name="btn_guardar" class="btn btn-primary w-100">Guardar</button></div>
                </form>
            </div>
            
            <table class="table table-hover">
                <thead><tr><th>Código</th><th>Título</th><th>Autor</th><th>Editorial</th><th>Año</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conexion, "SELECT * FROM libros");
                    while($f = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                            <td>{$f['codigo']}</td>
                            <td>{$f['titulo']}</td>
                            <td>{$f['autor']}</td>
                            <td>{$f['editorial']}</td>
                            <td>{$f['anio']}</td>
                            <td><a href='?eliminar={$f['id']}' class='btn btn-danger btn-sm'>Eliminar</a></td>
                        </tr>";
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