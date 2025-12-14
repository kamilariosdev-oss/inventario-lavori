<?php
require 'db.php';

// Datos del usuario administrador
$nombre = "Administrador";
$apellido = "Principal";
$correo = "admin@lavori.com";
$passwordPlano = "12345";
$rol = "Admin";
$estado = "activo";
$fecha = date("Y-m-d H:i:s");

// Encriptar contraseña
$passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

// Crear query
$stmt = $conexion->prepare("
    INSERT INTO usuario (nombre, apellido, correo, password_hash, rol, estado, fecha_registro)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("sssssss", 
    $nombre, 
    $apellido, 
    $correo, 
    $passwordHash, 
    $rol, 
    $estado, 
    $fecha
);

if ($stmt->execute()) {
    echo "✔ Usuario administrador creado correctamente.<br>";
    echo "📌 Correo: $correo<br>";
    echo "📌 Contraseña: $passwordPlano<br>";
} else {
    echo "❌ Error al crear el usuario: " . $conexion->error;
}
?>
