<?php

session_start();
require 'db.php';
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos_premium.css">

<meta charset="utf-8">
<title>Login - Inventario</title>
<style>
/* Fondo suave con degradado */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4A90E2, #6eb5ff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Tarjeta de login */
.login-container {
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    width: 350px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn .6s ease-out;
}

/* Título */
.login-container h2 {
    font-weight: 700;
    font-size: 24px;
    margin-bottom: 20px;
    color: #202020;
}

/* Inputs */
input {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #cfcfcf;
    margin-top: 12px;
    font-size: 15px;
    transition: .25s;
}

input:focus {
    border-color: #4A90E2;
    outline: none;
    box-shadow: 0 0 6px rgba(74, 144, 226, 0.4);
}

/* Centrado perfecto de inputs */
.login-container input {

        width: 100%;
}

.login-container form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: center;
        width: 100%;        
}

/* Botón */
button {
    width: 100%;
    padding: 14px;
    background: #4A90E2;
    color: white;
    border: none;
    border-radius: 10px;
    margin-top: 18px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s;
}

button:hover {
    background: #3b7ac4;
    transform: translateY(-2px);
}

.logo-login {
    width: 120px;
    margin-bottom: 10px;
    user-select: none;
}

/* Animación */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</head>
<body>
<div class="login-container">
  <img src="img/logo.png" alt="Lavori" class="logo-login">

  <h2>Inicio de sesión</h2>
  <form action="validar.php" method="POST">
    <input type="text" name="correo" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
  </form>
</div>
</body>
</html>
