body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #ff7a00, #ff3d00);
}

/* CENTRADO TOTAL */
.container {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* TARJETA */
.card {
    background: white;
    padding: 40px 30px;
    border-radius: 25px;
    width: 320px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

/* LOGO */
.logo {
    font-size: 50px;
    margin-bottom: 10px;
}

/* TITULO */
.card h1 {
    margin: 0;
    color: #ff3d00;
}

/* TEXTO */
.card p {
    color: #666;
    margin-bottom: 25px;
}

/* INPUTS */
.card input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 12px;
    border: 1px solid #ddd;
    font-size: 14px;
}

.card input:focus {
    border-color: #ff3d00;
    outline: none;
    box-shadow: 0 0 8px rgba(255,61,0,0.3);
}

/* BOTON */
.card button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #ff3d00, #ff7a00);
    color: white;
    border: none;
    border-radius: 20px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.card button:hover {
    transform: scale(1.05);
}