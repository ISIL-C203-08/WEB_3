<?php session_start(); 
if(!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); } ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="body-dashboard">
    <nav class="navbar navbar-dark bg-primary mb-5">
        <div class="container">
            <span class="navbar-brand">Biblioteca "SHIKYDO'S"</span>
            <a href="login.php" class="btn btn-outline-light btn-sm">Salir</a>
        </div>
    </nav>
    <div class="container">
        <h3 class="mb-4">Bienvenido, <?php echo $_SESSION['usuario']; ?></h3>
        <div class="row g-4">
            <div class="col-md-4"><div class="card p-4 text-center"><h5>📚 Libros</h5><a href="libros.php" class="btn btn-primary mt-3">Gestionar</a></div></div>
            <div class="col-md-4"><div class="card p-4 text-center"><h5>✍️ Autores</h5><a href="autores.php" class="btn btn-primary mt-3">Gestionar</a></div></div>
            <div class="col-md-4"><div class="card p-4 text-center"><h5>🏢 Editoriales</h5><a href="editoriales.php" class="btn btn-primary mt-3">Gestionar</a></div></div>
            <div class="col-md-6"><div class="card p-4 text-center"><h5>🎓 Estudiantes</h5><a href="estudiantes.php" class="btn btn-primary mt-3">Gestionar</a></div></div>
            <div class="col-md-6"><div class="card p-4 text-center"><h5>📂 Categorías</h5><a href="categorias.php" class="btn btn-primary mt-3">Gestionar</a></div></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>