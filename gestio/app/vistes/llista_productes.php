<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Llista de Productes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Gestió de Productes</h1>
        <div class="user-info">
            <a href="dashboard_admin.php">Tornar al Dashboard</a>
        </div>
    </header>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="form_producte.php" class="btn btn-success">Nou Producte</a>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Preu</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" style="text-align: center;">No hi ha productes registrats.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>