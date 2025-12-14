<!doctype html>
<html lang="nl">
<head><meta charset="utf-8"><title>overzicht leveranciers</title></head>
<body>
<h1>overzicht leveranciers</h1>

<table border="1" cellpadding="6">
  <tr>
    <th>naam</th>
    <th>contactpersoon</th>
    <th>leveranciernummer</th>
    <th>mobiel</th>
    <th>aantal verschillende producten</th>
    <th>toon producten</th>
  </tr>

  <?php foreach ($leveranciers as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['Naam']) ?></td>
      <td><?= htmlspecialchars($l['ContactPersoon']) ?></td>
      <td><?= htmlspecialchars($l['LeverancierNummer']) ?></td>
      <td><?= htmlspecialchars($l['Mobiel']) ?></td>
      <td><?= (int)$l['AantalVerschillendeProducten'] ?></td>
      <td><a href="<?= $base ?>/leveranciers/<?= (int)$l['Id'] ?>/producten">📦</a></td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= $base ?>/">home</a></p>
</body>
</html>
