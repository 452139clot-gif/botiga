<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Formulari Producte</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Dades Producte</h1>
        <div class="user-info">
            <a href="llista_productes.php">Tornar a la llista</a>
        </div>
    </header>
    <div class="container">
        <div class="card">
            <form action="#" method="POST">
                <label>ID Producte (4 digits):</label>
                <input type="number" name="id" required max="9999">

                <label>Nom Producte:</label>
                <input type="text" name="nom" required>

                <label>Preu (€):</label>
                <input type="number" name="preu" step="0.01" required>

                <button type="submit" class="btn btn-primary">Desar</button>
            </form>
        </div>
    </div>
</body>

</html>