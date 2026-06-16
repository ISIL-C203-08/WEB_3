<?php
session_start();
include 'conexion.php';
$u = $_POST['usuario']; $p = $_POST['password'];
$q = mysqli_query($conexion, "SELECT * FROM usuarios WHERE nombre_usuario = '$u' AND password = '$p'");
if (mysqli_num_rows($q) > 0) {
    $_SESSION['usuario'] = $u;
    header("Location: ../dashboard.php");
} else { echo "Error. <a href='../login.php'>Volver</a>"; }
?>