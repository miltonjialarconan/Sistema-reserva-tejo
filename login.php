<?php
include('conexion.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id,nombre,password,rol FROM usuarios WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $nombre, $hash, $rol);
    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $hash)) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['rol'] = $rol;
            if ($rol === 'admin') header('Location: admin.php');
            else header('Location: cliente.php');
            exit();
        } else {
            $error = 'Credenciales inválidas.';
        }
    } else {
        $error = 'Credenciales inválidas.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Tejo Online</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-sport">
<div class="card auth-card">
  <h1 class="brand">Tejo <span class="accent">Online</span></h1>
  <p class="lead">Accede a tu cuenta</p>
  <?php if(isset($_SESSION['mensaje'])) { echo '<div class="alert success">'.$_SESSION['mensaje'].'</div>'; unset($_SESSION['mensaje']); } ?>
  <?php if(isset($error)): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post" class="form">
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button class="btn btn-primary" type="submit">Iniciar sesión</button>
  </form>
  <p class="muted">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
</div>
<script src="js/scripts.js"></script>
</body>
</html>