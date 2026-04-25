<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="estilo.css">
<title>Carrito</title>
</head>
<body>

<h2>Carrito - Rápido 🛒</h2>

<p>Producto agregado correctamente ✔</p>

<a href="menu.php">Seguir comprando</a>

</body>
</html>