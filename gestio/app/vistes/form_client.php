<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Formulari Client</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Dades Client</h1>
        <div class="user-info">
            <a href="llista_clients.php">Tornar a la llista</a>
        </div>
    </header>
    <div class="container">
        <div class="card">
            <form action="#" method="POST">
                <label>Nom Usuari (4 chars):</label>
                <input type="text" name="nom_usuari" required maxlength="4">

                <label>Contrasenya:</label>
                <input type="password" name="contrasenya" required>

                <label>Nom Complet:</label>
                <input type="text" name="nom_complet" required>

                <label>Correu:</label>
                <input type="email" name="correu" required>

                <label>ID Numèric (4 digits):</label>
                <input type="number" name="id_client" required max="9999">

                <label>Adreça:</label>
                <textarea name="adreca" required></textarea>

                <label>Telèfon:</label>
                <input type="tel" name="telefon" required>

                <label>Núm Targeta (16 digits):</label>
                <input type="text" name="targeta" required maxlength="16" pattern="\d{16}">

                <label>CCV (3 digits):</label>
                <input type="text" name="ccv" required maxlength="3" pattern="\d{3}">

                <button type="submit" class="btn btn-primary">Desar</button>
            </form>
        </div>
    </div>
</body>

</html>