<h1 class="h3 mb-3">Équipements</h1>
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
    <?php if (!empty($equipements)): ?>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge rounded-pill <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" class="text-center">Aucun équipement</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>
