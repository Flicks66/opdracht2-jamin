<!doctype html>
<html lang="nl">
<head><meta charset="utf-8"><title>geleverde producten</title></head>
<body>

<h1>geleverde producten</h1>

<p>naam leverancier: <b><?= htmlspecialchars($leverancier['Naam']) ?></b></p>
<p>contactpersoon: <b><?= htmlspecialchars($leverancier['ContactPersoon']) ?></b></p>
<p>leverancier nr: <b><?= htmlspecialchars($leverancier['LeverancierNummer']) ?></b></p>
<p>mobiel: <b><?= htmlspecialchars($leverancier['Mobiel']) ?></b></p>

<table border="1" cellpadding="6">
  <tr>
    <th>naam product</th>
    <th>aantal in magazijn</th>
    <th>verpakkingseenheid (kg)</th>
    <th>laatste levering</th>
    <th>nieuwe levering</th>
  </tr>

  <?php foreach ($producten as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['ProductNaam']) ?></td>
      <td><?= $p['AantalInMagazijn'] === null ? 'NULL' : (int)$p['AantalInMagazijn'] ?></td>
      <td><?= $p['VerpakkingsEenheid'] === null ? '-' : htmlspecialchars((string)$p['VerpakkingsEenheid']) ?></td>
      <td><?= htmlspecialchars((string)$p['LaatsteLevering']) ?></td>
      <td>
        <a href="<?= $base ?>/leveranciers/<?= (int)$leverancier['Id'] ?>/producten/<?= (int)$p['ProductId'] ?>/levering" title="nieuwe levering">➕</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<p>
  <a href="<?= $base ?>/leveranciers">terug</a> |
  <a href="<?= $base ?>/">home</a>
</p>

</body>
</html>
