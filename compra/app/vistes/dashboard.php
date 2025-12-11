<?php
// require_once '../../classes/Sessio.php';
// if (!Sessio::checkRole('client')) header('Location: login.php');
// $usuari = Sessio::get('usuari');
$usuari = "Client (Simulat)"; // Placeholder
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Meva Botiga</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Espai Client</h1>
        <div class="user-info">
            Hola, <strong><?php echo $usuari; ?></strong>
            <a href="../index.php">Sortir</a>
        </div>
    </header>
    <div class="container">
        <div class="card">
            <h3>Què vols fer avui?</h3>
            <ul style="list-style-type: none; padding: 0;">
                <li style="margin: 10px 0;"><a href="perfil.php" class="btn btn-primary">Les meves dades</a></li>
                <li style="margin: 10px 0;"><a href="cataleg.php" class="btn btn-success">Anar a comprar (Cistella)</a>
                </li>
                <li style="margin: 10px 0;"><a href="comandes.php" class="btn btn-secondary">Les meves comandes</a></li>
                <li style="margin: 10px 0;"><a href="mailto:admin@forn.com" class="btn btn-danger">Sol·licitar canvi de
                        dades</a></li>
            </ul>
        </div>
    </div>
</body>

</html>