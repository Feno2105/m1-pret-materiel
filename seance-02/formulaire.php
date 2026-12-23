<?php 
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
$equipement_url = (int) ($_GET['equipement']);
$erreurs = [];

$valeurs_saisi = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => $equipement_url ?? '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

function dateValide(string $date): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]); // mois, jour, année
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs_saisi as $champ => $v) {
        $valeurs_saisi[$champ] = trim($_POST[$champ] ?? '');
    }
    if ($valeurs_saisi['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs_saisi['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $sortieOk = dateValide($valeurs_saisi['date_sortie']);
    $retourOk = dateValide($valeurs_saisi['date_retour']);

    if (!$sortieOk) {
        $erreurs[] = 'Date de sortie obligatoire ou invalide.';
    }
    if (!$retourOk) {
        $erreurs[] = 'Date de retour obligatoire ou invalide.';
    }
    if ($sortieOk && $retourOk && $valeurs_saisi['date_retour'] < $valeurs_saisi['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([(int) $valeurs_saisi['equipement']]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }
  // Enregistrement si sans erreur lors de la validation
  // Approche transactionnelle .
    if (empty($erreurs)) {
         $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        (int) $valeurs_saisi['equipement'],
        $valeurs_saisi['emprunteur'],
        $valeurs_saisi['email'],
        $valeurs_saisi['date_sortie'],
        $valeurs_saisi['date_retour'],
        $valeurs_saisi['remarques'] !== '' ? $valeurs_saisi['remarques'] : null,
    ]);

    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
    $stmt->execute([(int) $valeurs_saisi['equipement']]);

    $pdo->commit();

    header('Location: liste.php');
    exit;
    }
}



?>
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03"
          aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container">
    <h2 class="mb-3">Nouveau prêt</h2>
    <?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        <?php foreach ($erreurs as $erreur): ?>
          <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
    <form action="formulaire.php" method="post" novalidate>
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value='<?= e($valeurs_saisi['emprunteur']) ?>' required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value='<?= e($valeurs_saisi['email']) ?>' required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
         <select class="form-select" id="equipement" name="equipement"  required>
          <?php if (!empty($equipements)): ?>
            <option value="" selected>Choisir un équipement</option>
            <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === (int) $valeurs_saisi['equipement'] ? 'selected' : '' ?> > <?= e($eq['designation']) ?>(<?= e($eq['reference']) ?>)</option>
            <?php endforeach; ?>
            <?php else : ?>
              <option>Aucun équipement</option>
          <?php endif; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value='<?= e($valeurs_saisi['date_sortie']) ?>' required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value='<?= e($valeurs_saisi['date_retour']) ?>' required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs_saisi['remarques']) ?></textarea>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
      </div>
    </form>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary">
    <p class="mb-0"><small>© 2026 ITUniversity</small></p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>