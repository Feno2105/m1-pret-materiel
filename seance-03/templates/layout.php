<?php
$nav_equipements = $chemin_actuel === '/equipements' || str_starts_with($chemin_actuel, '/equipements/');
$nav_nouveau     = $chemin_actuel === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-md bg-body-tertiary" aria-label="Navigation principale">
    <div class="container">
      <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir ou fermer le menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link<?= $nav_equipements ? ' active' : '' ?>"<?= $nav_equipements ? ' aria-current="page"' : '' ?> href="<?= e(url('/equipements')) ?>">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $nav_nouveau ? ' active' : '' ?>"<?= $nav_nouveau ? ' aria-current="page"' : '' ?> href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
<?= $contenu ?>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary">
    <p class="mb-0"><small>© 2026 ITUniversity</small></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
