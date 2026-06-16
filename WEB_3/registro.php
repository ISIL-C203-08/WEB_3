<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/estilos.css"></head>
<body class="body-login">
    <div class="login-card">
        <h3>Crear Cuenta</h3>
        <form action="php/procesar_registro.php" method="POST">
            <input type="text" name="usuario" class="form-control mb-3" placeholder="Nuevo Usuario" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>
            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
        </form>
        <a href="login.php" class="btn btn-link w-100 mt-2">Volver al Login</a>
    </div>
</body>
</html>