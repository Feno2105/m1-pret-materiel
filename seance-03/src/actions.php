<?php
// ---------------------------------------------------------------
// Fonctions d'appui utilisées par les actions du formulaire
// ---------------------------------------------------------------

// Vérifie qu'une date est au format AAAA-MM-JJ et qu'elle existe au calendrier
function date_valide(string $date): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]); // mois, jour, année
}

// Affiche le formulaire de prêt (premier affichage ou ré-affichage après erreur)
function afficher_formulaire(array $valeurs, array $erreurs = []): void
{
    $equipements = connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
    ], 'Nouveau prêt');
}

// ---------------------------------------------------------------
// Une action par route (voir routes.php)
// ---------------------------------------------------------------

// GET /
function action_accueil(): void
{
    $pdo = connecter();

    $compteurs = [
        'total'       => (int) $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn(),
        'disponibles' => (int) $pdo->query("SELECT COUNT(*) FROM equipements WHERE etat = 'Disponible'")->fetchColumn(),
        'en_cours'    => (int) $pdo->query('SELECT COUNT(*) FROM prets WHERE date_retour_effective IS NULL')->fetchColumn(),
    ];

    vue('accueil', ['compteurs' => $compteurs], 'Accueil');
}

// GET /equipements
function action_liste(): void
{
    $equipements = connecter()
        ->query('SELECT * FROM equipements ORDER BY reference')
        ->fetchAll();

    vue('liste', ['equipements' => $equipements], 'Équipements');
}

// GET /equipements/{id}
function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, "L'équipement n°$id n'existe pas.");
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
    ], $equipement['reference'] . ' ' . $equipement['designation']);
}

// GET /prets/nouveau (option : ?equipement={id} pour présélectionner)
function action_formulaire(): void
{
    $equipement = (int) ($_GET['equipement'] ?? 0);

    afficher_formulaire([
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => $equipement > 0 ? (string) $equipement : '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ]);
}

// POST /prets/nouveau
function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    // Validations reprises de la séance 2
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie_ok = date_valide($valeurs['date_sortie']);
    $retour_ok = date_valide($valeurs['date_retour']);

    if (!$sortie_ok) {
        $erreurs[] = 'Date de sortie obligatoire ou invalide.';
    }
    if (!$retour_ok) {
        $erreurs[] = 'Date de retour obligatoire ou invalide.';
    }
    if ($sortie_ok && $retour_ok && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
    }

    $pdo = connecter();
    $equipement_id = (int) $valeurs['equipement'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement_id]);
    if ((int) $stmt->fetchColumn() === 0) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    // En cas d'erreur : ré-affichage avec les valeurs saisies et les messages
    if ($erreurs !== []) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    // Enregistrement du prêt et changement d'état dans une même transaction
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $equipement_id,
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipement_id]);

        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $equipement_id);
}

// POST /prets/{id}/retour
function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if ($pret === false) {
        erreur(404, "Le prêt n°$id n'existe pas.");
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, "Le prêt n°$id a déjà été rendu.");
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([(int) $pret['equipement_id']]);

        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
