<a href="<?= e(url('/equipements')) ?>" class="d-inline-block mb-3">← Retour à la liste</a>

<div class="card mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h1 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
      <span class="badge rounded-pill <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </div>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>" class="btn btn-info">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h2 class="h5 mb-3">Historique des prêts</h2>
<?php if (empty($prets)): ?>
  <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($prets as $pret): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>
          <?= e($pret['emprunteur']) ?>
          · <?= e(date('d/m/Y', strtotime($pret['date_sortie']))) ?>
          → <?= e(date('d/m/Y', strtotime($pret['date_retour_effective'] ?? $pret['date_retour_prevue']))) ?>
          <?php if ($pret['date_retour_effective'] === null): ?>
            <span class="badge text-bg-warning ms-1">en cours, retour prévu</span>
          <?php endif; ?>
          <?php if ($pret['remarques'] !== null): ?>
            <br><small class="text-body-secondary"><?= e($pret['remarques']) ?></small>
          <?php endif; ?>
        </span>
        <?php if ($pret['date_retour_effective'] === null): ?>
          <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post" class="mb-0">
            <button type="submit" class="btn btn-sm btn-success">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
