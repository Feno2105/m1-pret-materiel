<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VP-001 Vidéoprojecteur | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-md bg-body-tertiary" aria-label="Navigation principale">
    <div class="container">
      <a class="navbar-brand" href="index.html">Prêt de matériel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir ou fermer le menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="liste.html">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <a href="liste.html" class="d-inline-block mb-3">← Retour à la liste</a>

    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h1 class="h4 mb-0">VP-001 · Vidéoprojecteur</h1>
          <span class="badge rounded-pill text-bg-success">Disponible</span>
        </div>
        <p class="text-body">Salle 4 · acheté en 2023</p>
        <a href="formulaire.html" class="btn btn-info">Emprunter</a>
      </div>
    </div>

    <h2 class="h5 mb-3">Historique des prêts</h2>
    <ul>
      <li>Feno · 12/12 → 14/12</li>
      <li>Hasina · 19/12 → 19/12</li>
    </ul>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary">
    <p class="mb-0"><small>© 2026 ITUniversity</small></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>