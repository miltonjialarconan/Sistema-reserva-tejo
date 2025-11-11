<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'cliente') {
    header('Location: login.php');
    exit();
}
$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['usuario_nombre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_reserva'])) {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $cancha = $_POST['cancha'];

    $stmt = mysqli_prepare($conn, "SELECT id FROM reservas WHERE fecha=? AND hora=? AND cancha=? AND estado!='cancelada'");
    mysqli_stmt_bind_param($stmt, 'sss', $fecha, $hora, $cancha);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $error = 'La franja seleccionada ya está ocupada.';
    } else {
        $ins = mysqli_prepare($conn, "INSERT INTO reservas (usuario_id,fecha,hora,cancha) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($ins, 'isss', $usuario_id, $fecha, $hora, $cancha);
        if (mysqli_stmt_execute($ins)) {
            $success = 'Reserva creada correctamente.';
        } else {
            $error = 'Error al crear la reserva.';
        }
    }
}

if (isset($_GET['cancelar'])) {
    $idr = intval($_GET['cancelar']);
    $del = mysqli_prepare($conn, "UPDATE reservas SET estado='cancelada' WHERE id=? AND usuario_id=?");
    mysqli_stmt_bind_param($del, 'ii', $idr, $usuario_id);
    mysqli_stmt_execute($del);
    header('Location: cliente.php');
    exit();
}

$reservas = mysqli_query($conn, "SELECT * FROM reservas WHERE usuario_id=$usuario_id ORDER BY fecha DESC");
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cliente - Tejo Online</title>
<link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="bg-dashboard">
<header class="topbar">
  <div class="brand">Tejo <span class="accent">Online</span></div>
  <div class="user">Bienvenido, <?= htmlspecialchars($usuario_nombre) ?> | <a href="logout.php">Cerrar sesión</a></div>
</header>
<main class="container">
  <section class="panel">
    <h2>Crear reserva</h2>
    <?php if(isset($error)): ?><div class="alert error"><?= $error ?></div><?php endif; ?>
    <?php if(isset($success)): ?><div class="alert success"><?= $success ?></div><?php endif; ?>
    <form method="post" class="form-inline">
      <input type="date" name="fecha" required>
      <input type="time" name="hora" required>
      <select name="cancha" required>
        <option value="Cancha 1">Cancha 1</option>
        <option value="Cancha 2">Cancha 2</option>
        <option value="Cancha 3">Cancha 3</option>
      </select>
      <button class="btn btn-primary" name="crear_reserva" type="submit">Reservar</button>
    </form>
  </section>

  <section class="panel">
    <h2>Mis reservas</h2>
    <table class="table">
      <thead><tr><th>ID</th><th>Fecha</th><th>Hora</th><th>Cancha</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($reservas)): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= $r['fecha'] ?></td>
          <td><?= $r['hora'] ?></td>
          <td><?= $r['cancha'] ?></td>
          <td><?= $r['estado'] ?></td>
          <td>
            <?php if($r['estado']==='pendiente'): ?>
              <a class="btn btn-danger" href="cliente.php?cancelar=<?= $r['id'] ?>">Cancelar</a>
            <?php else: ?> - <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </section>
</main>
</body>
</html>