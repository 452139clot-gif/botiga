<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestió</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Accés Gestió</h1>
        <div class="user-info">
            <a href="../index.php">Tornar a l'inici</a>
        </div>
    </header>
    <div class="container">
        <div class="card" style="max-width: 400px; margin: 50px auto;">
            <h2>Iniciar Sessió</h2>
            <form action="../controllers/login_controller.php" method="POST">
                <div>
                    <label for="usuari">Usuari:</label>
                    <input type="text" id="usuari" name="usuari" required>
                </div>
                <div>
                    <label for="contrasenya">Contrasenya:</label>
                    <input type="password" id="contrasenya" name="contrasenya" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%">Entrar</button>
            </form>
        </div>
    </div>
</body>

</html>