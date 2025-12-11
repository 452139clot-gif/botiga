<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Llista de Treballadors</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <h1>Gestió de Treballadors</h1>
        <div class="user-info">
            <a href="dashboard_admin.php">Tornar al Dashboard</a>
        </div>
    </header>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="form_treballador.php" class="btn btn-success">Nou Treballador</a>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom Usuari</th>
                        <th>Nom Complet</th>
                        <th>Tipus</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Placeholder row -->
                    <tr>
                        <td>1</td>
                        <td>admin</td>
                        <td>Administrador Sistema</td>
                        <td>Administrador</td>
                        <td>
                            <a href="form_treballador.php?id=1" class="btn btn-primary">Editar</a>
                            <a href="#" class="btn btn-danger">Esborrar</a>
                            <a href="#" class="btn btn-secondary">PDF</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>