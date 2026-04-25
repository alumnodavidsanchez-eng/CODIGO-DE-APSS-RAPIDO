<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['correo']) && !empty($_POST['password'])) {
        $_SESSION['usuario'] = $_POST['correo'];
        header("Location: menu.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Rápido</title>

<style>
body{
    margin:0;
    font-family:Arial;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ff7a00,#ff3d00);
}

.card{
    background:white;
    padding:40px;
    border-radius:20px;
    width:320px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.logo{
    font-size:50px;
}

h1{
    margin:10px 0;
    color:#ff3d00;
}

p{
    color:gray;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#ff3d00;
    color:white;
    border:none;
    border-radius:15px;
    font-size:16px;
}
</style>

</head>

<body>

<div class="card">
    <div class="logo">🍔</div>
    <h1>Rápido</h1>
    <p>Pide sin filas, rápido y fácil</p>

    <form method="POST">
        <input type="email" name="correo" placeholder="Correo">
        <input type="password" name="password" placeholder="Contraseña">
        <button>Entrar</button>
    </form>
</div>

</body>
</html>