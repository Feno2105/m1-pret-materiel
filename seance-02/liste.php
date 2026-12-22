<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand" href="index.html">Prêt de matériel</a>
                <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <h2>Équipements</h2>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
                    <td><a href="detail.html" class="btn btn-outline-primary">Voir</a></td>
                </tr>
                <tr>
                    <td>CA-001</td>
                    <td>Caméra</td>
                    <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
                    <td><a href="detail.html" class="btn btn-outline-primary">Voir</a></td>
                </tr>
                <tr>
                    <td>EE-001</td>
                    <td>Ecran externe</td>
                    <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
                    <td><a href="detail.html" class="btn btn-outline-primary">Voir</a></td>
                </tr>
                <tr>
                    <td>MC-001</td>
                    <td>Microphone</td>
                    <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
                    <td><a href="detail.html" class="btn btn-outline-primary">Voir</a></td>
                </tr>
            </tbody>
        </table>
    </main>

    <footer class="container border-top mt-5 py-3 text-center text-body-secondary">
        <p class="mb-0"><small>© 2026 ITUniversity</small></p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>