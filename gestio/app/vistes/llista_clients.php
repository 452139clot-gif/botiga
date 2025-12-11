<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Llista de Clients</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Gestió de Clients</h1>
        <div class="user-info">
            <a href="dashboard_admin.php">Tornar al Dashboard</a>
        </div>
    </header>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="form_client.php" class="btn btn-success">Nou Client</a>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom Usuari</th>
                        <th>Nom Complet</th>
                        <th>Telèfon</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" style="text-align: center;">No hi ha clients registrats.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>