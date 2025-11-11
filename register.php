<?php
include('conexion.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'El correo ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn, "INSERT INTO usuarios (nombre,email,password,rol) VALUES (?,?,?, 'cliente')");
            mysqli_stmt_bind_param($ins, 'sss', $nombre, $email, $hash);
            if (mysqli_stmt_execute($ins)) {
                $_SESSION['mensaje'] = 'Registro exitoso. Ya puedes iniciar sesión.';
                header('Location: login.php');
                exit();
            } else {
                $error = 'Error al registrar. Intente nuevamente.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registro - Tejo Online</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-sport">
<div class="card auth-card">
  <h1 class="brand">Tejo <span class="accent">Online</span></h1>
  <p class="lead">Crea tu cuenta para reservar canchas</p>
  <?php if(isset($error)): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post" class="form">
    <input name="nombre" placeholder="Nombre completo" required>
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <input type="password" name="password" placeholder="Contraseña (mín 6 caracteres)" required>
    <button class="btn btn-primary" type="submit">Registrarme</button>
  </form>
  <p class="muted">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</div>
<script src="js/scripts.js"></script>
</body>
</html>