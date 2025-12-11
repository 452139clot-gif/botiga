<?php
// require_once '../../classes/Sessio.php';
// if (!Sessio::checkRole('administrador')) header('Location: login.php');
// $usuari = Sessio::get('usuari');
$usuari = "Admin (Simulat)"; // Placeholder
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrador</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Panell d'Administració</h1>
        <div class="user-info">
            Administrador: <strong><?php echo $usuari; ?></strong>
            <!-- <a href="../controllers/logout.php">Sortir</a> -->
            <a href="../index.php">Sortir (Simulat)</a>
        </div>
    </header>
    <div class="container">
        <h2>Gestió de la Botiga</h2>
        <div class="card">
            <h3>Menú Principal</h3>
            <ul>
                <li><a href="llista_treballadors.php">Gestió de Treballadors</a></li>
                <li><a href="llista_clients.php">Gestió de Clients</a></li>
                <li><a href="llista_productes.php">Gestió de Productes</a></li>
                <li><a href="llista_comandes.php">Gestió de Comandes</a></li>
            </ul>
        </div>
    </div>
</body>

</html>