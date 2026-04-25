<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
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
    background:#f2f2f2;
}

.app{
    max-width:400px;
    margin:auto;
    padding:20px;
}

.header{
    font-size:22px;
    font-weight:bold;
    margin-bottom:15px;
}

.card{
    display:flex;
    align-items:center;
    background:white;
    padding:12px;
    margin-bottom:12px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card img{
    width:65px;
    height:65px;
    border-radius:10px;
    object-fit:cover;
}

.info{
    flex:1;
    margin-left:10px;
}

.info h3{
    margin:0;
}

.info p{
    margin:5px 0;
    color:#ff3d00;
    font-weight:bold;
}

.control{
    display:flex;
    align-items:center;
}

.control button{
    background:#ff3d00;
    color:white;
    border:none;
    width:30px;
    height:30px;
    border-radius:50%;
    font-size:18px;
}

.control span{
    margin:0 10px;
}

.resumen{
    background:white;
    padding:15px;
    border-radius:15px;
    margin-top:15px;
}

.pagar{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#ff3d00;
    color:white;
    border:none;
    border-radius:15px;
    font-size:16px;
}

.logout{
    display:block;
    text-align:center;
    margin-top:10px;
    color:#ff3d00;
    text-decoration:none;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    width:260px;
}

.modal-content select{
    width:100%;
    padding:10px;
    margin:10px 0;
}

.modal-content button{
    width:100%;
    padding:10px;
    background:#ff3d00;
    color:white;
    border:none;
    border-radius:10px;
}
</style>

</head>

<body>

<div class="app">

<div class="header">🍔 Rápido</div>

<!-- PRODUCTOS -->

<div class="card">
    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300">
    <div class="info">
        <h3>Hamburguesa</h3>
        <p>$120</p>
    </div>
    <div class="control">
        <button onclick="menos('p1')">-</button>
        <span id="p1">1</span>
        <button onclick="mas('p1')">+</button>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1550304943-4f24f54ddde9?w=300">
    <div class="info">
        <h3>Ensalada</h3>
        <p>$100</p>
    </div>
    <div class="control">
        <button onclick="menos('p2')">-</button>
        <span id="p2">1</span>
        <button onclick="mas('p2')">+</button>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1594007654729-407eedc4be65?w=300">
    <div class="info">
        <h3>Pizza</h3>
        <p>$380</p>
    </div>
    <div class="control">
        <button onclick="menos('p3')">-</button>
        <span id="p3">1</span>
        <button onclick="mas('p3')">+</button>
    </div>
</div>

<!-- RESUMEN -->
<div class="resumen">
    <p>Total: $<span id="total">0</span></p>
    <p>⏱️ Tiempo: <span id="tiempo">0</span> min</p>
    <p>🕒 Entrega: <span id="hora"></span></p>
</div>

<button class="pagar" onclick="mostrarPago()">Pagar</button>
<a href="logout.php" class="logout">Cerrar sesión</a>

</div>

<!-- MODAL DE PAGO -->
<div id="modalPago" class="modal">
    <div class="modal-content">
        <h3>💳 Método de pago</h3>

        <select id="metodo">
            <option>Efectivo</option>
            <option>Tarjeta</option>
        </select>

        <button onclick="procesarPago()">Confirmar pago</button>
    </div>
</div>

<script>

let precios = {p1:120,p2:100,p3:380};
let tiempos = {p1:10,p2:5,p3:15};

function mas(id){
    let c = document.getElementById(id);
    c.innerText++;
    calcular();
}

function menos(id){
    let c = document.getElementById(id);
    if(c.innerText > 0) c.innerText--;
    calcular();
}

function calcular(){
    let total = 0;
    let tiempo = 5;

    for(let id in precios){
        let cant = parseInt(document.getElementById(id).innerText);
        total += cant * precios[id];
        tiempo += cant * tiempos[id];
    }

    document.getElementById("total").innerText = total;
    document.getElementById("tiempo").innerText = tiempo;

    let ahora = new Date();
    let entrega = new Date(ahora.getTime() + tiempo*60000);

    document.getElementById("hora").innerText =
        entrega.toLocaleTimeString('es-MX',{hour:'2-digit',minute:'2-digit'});
}

/* MOSTRAR MODAL */
function mostrarPago(){
    document.getElementById("modalPago").style.display = "flex";
}

/* PROCESAR PAGO */
function procesarPago(){
    let metodo = document.getElementById("metodo").value;

    alert("✅ Pago realizado con " + metodo);

    document.getElementById("modalPago").style.display = "none";
}

calcular();

</script>

</body>
</html>