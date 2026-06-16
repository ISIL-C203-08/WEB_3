<?php
include 'conexion.php';
if($_POST) {
    $u = $_POST['usuario'];
    $p = $_POST['password'];
    $sql = "INSERT INTO usuarios (nombre_usuario, password) VALUES ('$u', '$p')";
    if(mysqli_query($conexion, $sql)) {
        header("Location: ../login.php?mensaje=registrado");
    }
}
?>