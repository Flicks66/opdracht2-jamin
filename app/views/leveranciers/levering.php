<!doctype html>
<html lang="nl">
<head><meta charset="utf-8"><title>levering product</title></head>
<body>

<h1>levering product</h1>

<p>product: <b><?= htmlspecialchars($productnaam ?? 'onbekend') ?></b></p>

<p>naam leverancier: <b><?= htmlspecialchars($leverancier['Naam'] ?? '') ?></b></p>
<p>contactpersoon: <b><?= htmlspecialchars($leverancier['ContactPersoon'] ?? '') ?></b></p>
<p>mobiel: <b><?= htmlspecialchars($leverancier['Mobiel'] ?? '') ?></b></p>

<form method="post">
  <p>
    aantal producteenheden:
    <input type="number" name="aantal" required min="1">
  </p>

  <p>
    datum eerstvolgende levering:
    <input type="date" name="datum_eerstvolgende" required>
  </p>

  <button type="submit">sla op</button>
</form>

<p>
  <a href="<?= $base ?>/leveranciers/<?= (int)$leverancier['Id'] ?>/producten">terug</a> |
  <a href="<?= $base ?>/">home</a>
</p>

</body>
</html>
