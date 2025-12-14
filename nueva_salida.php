<?php
session_start();
require 'seguridad.php';
require 'db.php';

// Obtener materiales
$materiales = $conn->query("SELECT id_material, nombre_material, cantidad_actual FROM materiales ORDER BY nombre_material");
?>
<!DOCTYPE html>
<html lang='es'>
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset='UTF-8'>
<title>Nueva salida</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos_premium.css">
<style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f8;
            margin: 0;
            padding: 40px 15px;
        }

        .form-wrapper {
            max-width: 550px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            animation: fadeIn .6s ease-out;
        }

        .form-wrapper h2 {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #1f1f1f;
        }

        .form-wrapper label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            color: #333;
        }

        .form-wrapper select,
        .form-wrapper input,
        .form-wrapper textarea {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #dcdcdc;
            background: #fafafa;
            font-size: 15px;
            margin-bottom: 18px;
            transition: .25s ease;
        }

        .form-wrapper select:focus,
        .form-wrapper input:focus,
        .form-wrapper textarea:focus {
            border-color: #4A90E2;
            background: #ffffff;
            box-shadow: 0 0 8px rgba(74,144,226,0.35);
            outline: none;
        }

        textarea {
            min-height: 110px;
            resize: none;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #4A90E2, #78b3ff);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #3b7ac4, #5fa4ff);
            box-shadow: 0 6px 15px rgba(0,0,0,0.18);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="form-wrapper">

<h2>Registrar Salida</h2>

<form action="procesar_salida.php" method="POST">
    
    <label>Material:</label>
    <select name="id_material" required>
        <option value="">Seleccione...</option>
        <?php while ($m = $materiales->fetch_assoc()): ?>
            <option value="<?= $m['id_material'] ?>">
                <?= $m['nombre_material'] ?> (Stock: <?= $m['cantidad_actual'] ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" required>

    <label>Descripción:</label>
    <textarea name="descripcion" required>Salida de material</textarea>

<button type="submit" class="btn-submit">
    Registrar salida
</button>
</form>
        </div>
</body>
</html>
