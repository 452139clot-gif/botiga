<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Catàleg - Forn de Pa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>El Nostre Catàleg</h1>
        <div class="user-info">
            <a href="dashboard.php">Dashboard</a> |
            <a href="cistella.php">Veure Cistella</a>
        </div>
    </header>
    <div class="container">
        <div class="product-grid">
            <!-- Placeholder product -->
            <div class="product-card">
                <h3>Pa de Pagès</h3>
                <span class="price">1.20€</span>
                <p>Cruixent i deliciós.</p>
                <form action="#" method="POST">
                    <input type="hidden" name="id_producte" value="1">
                    <input type="number" name="quantitat" value="1" min="1" style="width: 50px; margin-bottom: 10px;">
                    <button type="button" class="btn btn-buy">Afegir</button>
                </form>
            </div>
            <div class="product-card">
                <h3>Croissant</h3>
                <span class="price">0.90€</span>
                <p>De mantega.</p>
                <form action="#" method="POST">
                    <input type="hidden" name="id_producte" value="2">
                    <input type="number" name="quantitat" value="1" min="1" style="width: 50px; margin-bottom: 10px;">
                    <button type="button" class="btn btn-buy">Afegir</button>
                </form>
            </div>
        </div>
        <div style="margin-top: 20px; text-align: center;">
            <a href="dashboard.php" class="btn btn-secondary"
                style="background-color: #7f8c8d; color: white;">Tornar</a>
        </div>
    </div>
</body>

</html>