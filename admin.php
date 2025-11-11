<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header('Location: login.php');
    exit();
}
$usuario_nombre = $_SESSION['usuario_nombre'];

if (isset($_GET['confirmar'])) {
    $id = intval($_GET['confirmar']);
    $up = mysqli_prepare($conn, "UPDATE reservas SET estado='confirmada' WHERE id=?"); mysqli_stmt_bind_param($up,'i',$id); mysqli_stmt_execute($up);
    header('Location: admin.php'); exit();
}
if (isset($_GET['cancelar'])) {
    $id = intval($_GET['cancelar']);
    $up = mysqli_prepare($conn, "UPDATE reservas SET estado='cancelada' WHERE id=?"); mysqli_stmt_bind_param($up,'i',$id); mysqli_stmt_execute($up);
    header('Location: admin.php'); exit();
}

$total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM reservas"))['t'];
$pend = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM reservas WHERE estado='pendiente'"))['t'];
$conf = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM reservas WHERE estado='confirmada'"))['t'];
$can = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM reservas WHERE estado='cancelada'"))['t'];

$por_cancha = mysqli_query($conn, "SELECT cancha, COUNT(*) as total FROM reservas GROUP BY cancha");

$graf = mysqli_query($conn, "SELECT DATE_FORMAT(fecha,'%Y-%m') as mes, COUNT(*) as total FROM reservas GROUP BY mes ORDER BY mes ASC");
$meses=[]; $tot=[];
while($g=mysqli_fetch_assoc($graf)){ $meses[]=$g['mes']; $tot[]=$g['total']; }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - Tejo Online</title>
<link rel="stylesheet" href="css/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-dashboard">
<header class="topbar">
  <div class="brand">Tejo <span class="accent">Online</span></div>
  <div class="user">Admin: <?= htmlspecialchars($usuario_nombre) ?> | <a href="logout.php">Salir</a></div>
</header>
<main class="container">
  <section class="panel stats-grid">
    <div class="stat"><h3><?= $total_res ?></h3><p>Total reservas</p></div>
    <div class="stat"><h3><?= $pend ?></h3><p>Pendientes</p></div>
    <div class="stat"><h3><?= $conf ?></h3><p>Confirmadas</p></div>
    <div class="stat"><h3><?= $can ?></h3><p>Canceladas</p></div>
  </section>

  <section class="panel">
    <h2>Reservas</h2>
    <table class="table">
      <thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Hora</th><th>Cancha</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
      <?php
      $all = mysqli_query($conn, "SELECT r.*, u.nombre as cliente FROM reservas r JOIN usuarios u ON r.usuario_id=u.id ORDER BY r.fecha DESC");
      while($row=mysqli_fetch_assoc($all)):
      ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['cliente']) ?></td>
          <td><?= $row['fecha'] ?></td>
          <td><?= $row['hora'] ?></td>
          <td><?= $row['cancha'] ?></td>
          <td><?= $row['estado'] ?></td>
          <td>
            <?php if($row['estado']==='pendiente'): ?>
              <a class="btn btn-primary" href="admin.php?confirmar=<?= $row['id'] ?>">Confirmar</a>
              <a class="btn btn-danger" href="admin.php?cancelar=<?= $row['id'] ?>">Cancelar</a>
            <?php else: ?> - <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </section>

  <section class="panel">
    <h2>Reservas por Cancha</h2>
    <table class="table">
      <thead><tr><th>Cancha</th><th>Total</th></tr></thead>
      <tbody>
      <?php while($p=mysqli_fetch_assoc($por_cancha)): ?>
        <tr><td><?= $p['cancha'] ?></td><td><?= $p['total'] ?></td></tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </section>

  <section class="panel">
    <h2>Gráfico: Reservas por Mes</h2>
    <canvas id="chartMes" height="80"></canvas>
  </section>
</main>

<script>
const ctx = document.getElementById('chartMes').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($meses) ?>,
        datasets: [{ label: 'Reservas', data: <?= json_encode($tot) ?>, backgroundColor: '#ff7a18' }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
</body>
</html>