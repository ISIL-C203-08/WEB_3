<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Login</title>
</head>
<body class="body-login">
    <div class="login-card" style="max-width: 400px; width: 100%;">
        <?php if(isset($_GET['mensaje'])): ?>
            <div class="alert alert-success">Cuenta creada con éxito.</div>
        <?php endif; ?>
        <h2 class="text-center mb-4" style="color: #A0522D;">Log in</h2>
        <form action="php/validar_login.php" method="POST">
            <div class="mb-3"><input type="text" name="usuario" class="form-control" placeholder="Username" required></div>
            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
            <button type="submit" class="btn btn-primary w-100">Log in</button>
        </form>
        <div class="mt-3 text-center">
            <a href="recuperar_password.php" style="color: #A0522D;">Forgot Password?</a>
            <hr><a href="registro.php" style="color: #A0522D; font-weight: bold;">Create an Account</a>
        </div>
    </div>
</body>
</html>