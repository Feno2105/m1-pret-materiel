<h1 class="h3 mb-3">Bienvenue</h1>
<p class="text-body-secondary mb-4">Gestion des prêts de matériel : consultez les équipements et enregistrez un nouveau prêt.</p>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <p class="text-body-secondary mb-1">Équipements</p>
        <p class="h3 mb-0"><?= (int) $compteurs['total'] ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <p class="text-body-secondary mb-1">Disponibles</p>
        <p class="h3 mb-0"><?= (int) $compteurs['disponibles'] ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <p class="text-body-secondary mb-1">Prêts en cours</p>
        <p class="h3 mb-0"><?= (int) $compteurs['en_cours'] ?></p>
      </div>
    </div>
  </div>
</div>

<a href="<?= e(url('/equipements')) ?>" class="btn btn-primary">Voir les équipements</a>
<a href="<?= e(url('/prets/nouveau')) ?>" class="btn btn-outline-primary">Nouveau prêt</a>
