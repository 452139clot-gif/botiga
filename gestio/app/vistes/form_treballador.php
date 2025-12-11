<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Formulari Treballador</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Dades Treballador</h1>
        <div class="user-info">
            <a href="llista_treballadors.php">Tornar a la llista</a>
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

                <label>Tipus:</label>
                <select name="tipus">
                    <option value="treballador">Treballador</option>
                    <option value="administrador">Administrador</option>
                </select>

                <label>ID Numèric (4 digits):</label>
                <input type="number" name="id_treballador" required max="9999">

                <label>Adreça:</label>
                <textarea name="adreca" required></textarea>

                <label>Telèfon:</label>
                <input type="tel" name="telefon" required>

                <button type="submit" class="btn btn-primary">Desar</button>
            </form>
        </div>
    </div>
</body>

</html>