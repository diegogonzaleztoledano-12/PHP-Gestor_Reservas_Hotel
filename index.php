<?php
session_start();
require_once 'db/installBD.php';
instalarBD();

$mensajeUltimaVisita = "";
if (isset($_COOKIE['ultima_visita'])) {
    $mensajeUltimaVisita = "Tu última visita fue: " . $_COOKIE['ultima_visita'];
} else {
    $mensajeUltimaVisita = "Esta es tu primera visita.";
}

setcookie('ultima_visita', date('d-m-Y H:i'), time() + (86400 * 30), "/");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hotel Ribera - Gestión de Reservas</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header>
        <h1>Hotel Ribera</h1>
    </header>

    <nav>
        <?php if (isset($_SESSION['usuario'])): ?>
            <a href="index.php?controller=Hoteles&action=listar">Hoteles</a>
            <a href="index.php?controller=Reservas&action=listar">Mis Reservas</a>
            <a href="index.php?controller=Usuarios&action=cerrarSesion">Cerrar Sesión (<?php echo $_SESSION['usuario']; ?>)</a>
        <?php else: ?>
            <span style="color:whitesmoke">Bienvenido a la gestión de reservas, <?php echo $mensajeUltimaVisita; ?></span>

        <?php endif; ?>
    </nav>

    <div class="content">
        <?php require_once 'frontcontroller.php'; ?>
    </div>
</body>
</html>