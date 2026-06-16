<?php
$conexion = mysqli_connect("localhost", "root", "", "db_biblioteca");
if (!$conexion) { die("Error: " . mysqli_connect_error()); }
?>