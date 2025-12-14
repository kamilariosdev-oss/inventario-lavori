<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $correo   = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';

    // Buscar usuario
    $stmt = $conn->prepare("SELECT id_usuario, nombre, apellido, password_hash, rol  
                            FROM usuario  
                            WHERE correo = ? AND estado = 'Activo' LIMIT 1");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $usuario['password_hash'])) {

            // Crear sesión
            $_SESSION['usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre']  = $usuario['nombre'] . " " . $usuario['apellido'];
            $_SESSION['rol']     = $usuario['rol'];

            header("Location: dashboard.php");
            exit;
        }
    }

    // Si algo falla → regresar con error
    echo "<script>alert('Credenciales incorrectas'); window.location='login.php';</script>";
}
?>