<?php
include 'php/conexion.php';
// Recibimos el ID y la tabla desde la URL
$id = $_GET['id'];
$tabla = $_GET['tabla'];

// --- LÓGICA DE ACTUALIZACIÓN ---
if(isset($_POST['btn_editar'])){
    if($tabla == 'libros'){
        mysqli_query($conexion, "UPDATE libros SET codigo='{$_POST['codigo']}', titulo='{$_POST['titulo']}', autor='{$_POST['autor']}', editorial='{$_POST['editorial']}', anio='{$_POST['anio']}' WHERE id=$id");
    } elseif($tabla == 'estudiantes'){
        mysqli_query($conexion, "UPDATE estudiantes SET codigo='{$_POST['codigo']}', nombre='{$_POST['nombre']}', apellidos='{$_POST['apellidos']}', carrera='{$_POST['carrera']}', telefono='{$_POST['telefono']}' WHERE id=$id");
    } elseif($tabla == 'autores'){
        mysqli_query($conexion, "UPDATE autores SET nombre='{$_POST['nombre']}', nacionalidad='{$_POST['nacionalidad']}' WHERE id=$id");
    } elseif($tabla == 'editoriales'){
        mysqli_query($conexion, "UPDATE editoriales SET nombre='{$_POST['nombre']}', direccion='{$_POST['direccion']}' WHERE id=$id");
    } elseif($tabla == 'categorias'){
        mysqli_query($conexion, "UPDATE categorias SET nombre='{$_POST['nombre']}', descripcion='{$_POST['descripcion']}' WHERE id=$id");
    }
    header("Location: $tabla.php"); // Regresa al mantenimiento correspondiente
    exit();
}

// Obtenemos los datos actuales para rellenar el formulario
$res = mysqli_query($conexion, "SELECT * FROM $tabla WHERE id=$id");
$f = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="body-dashboard">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow p-4">
            <h3 class="mb-4">Editar <?php echo ucfirst($tabla); ?></h3>
            <form method="POST">
                
                <?php if($tabla == 'libros'): ?>
                    <div class="mb-2"><input type="text" name="codigo" class="form-control" value="<?php echo $f['codigo']; ?>" placeholder="Código" required></div>
                    <div class="mb-2"><input type="text" name="titulo" class="form-control" value="<?php echo $f['titulo']; ?>" placeholder="Título" required></div>
                    <div class="mb-2"><input type="text" name="autor" class="form-control" value="<?php echo $f['autor']; ?>" placeholder="Autor" required></div>
                    <div class="mb-2"><input type="text" name="editorial" class="form-control" value="<?php echo $f['editorial']; ?>" placeholder="Editorial" required></div>
                    <div class="mb-3"><input type="number" name="anio" class="form-control" value="<?php echo $f['anio']; ?>" placeholder="Año" required></div>

                <?php elseif($tabla == 'estudiantes'): ?>
                    <div class="mb-2"><input type="text" name="codigo" class="form-control" value="<?php echo $f['codigo']; ?>" placeholder="Código" required></div>
                    <div class="mb-2"><input type="text" name="nombre" class="form-control" value="<?php echo $f['nombre']; ?>" placeholder="Nombre" required></div>
                    <div class="mb-2"><input type="text" name="apellidos" class="form-control" value="<?php echo $f['apellidos']; ?>" placeholder="Apellidos" required></div>
                    <div class="mb-2"><input type="text" name="carrera" class="form-control" value="<?php echo $f['carrera']; ?>" placeholder="Carrera" required></div>
                    <div class="mb-3"><input type="text" name="telefono" class="form-control" value="<?php echo $f['telefono']; ?>" placeholder="Teléfono" required></div>

                <?php elseif($tabla == 'autores'): ?>
                    <div class="mb-2"><input type="text" name="nombre" class="form-control" value="<?php echo $f['nombre']; ?>" placeholder="Nombre" required></div>
                    <div class="mb-3"><input type="text" name="nacionalidad" class="form-control" value="<?php echo $f['nacionalidad']; ?>" placeholder="Nacionalidad" required></div>

                <?php elseif($tabla == 'editoriales'): ?>
                    <div class="mb-2"><input type="text" name="nombre" class="form-control" value="<?php echo $f['nombre']; ?>" placeholder="Nombre" required></div>
                    <div class="mb-3"><input type="text" name="direccion" class="form-control" value="<?php echo $f['direccion']; ?>" placeholder="Dirección" required></div>

                <?php elseif($tabla == 'categorias'): ?>
                    <div class="mb-2"><input type="text" name="nombre" class="form-control" value="<?php echo $f['nombre']; ?>" placeholder="Nombre" required></div>
                    <div class="mb-3"><input type="text" name="descripcion" class="form-control" value="<?php echo $f['descripcion']; ?>" placeholder="Descripción" required></div>
                <?php endif; ?>

                <button type="submit" name="btn_editar" class="btn btn-primary w-100">Guardar Cambios</button>
                <a href="<?php echo $tabla; ?>.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>