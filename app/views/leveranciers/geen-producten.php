<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>geen geleverde producten</title>
  <meta http-equiv="refresh" content="3;url=<?= htmlspecialchars($base) ?>/leveranciers">
</head>
<body>

<h1>geleverde producten</h1>

<p>naam leverancier: <b><?= htmlspecialchars($leverancier['Naam']) ?></b></p>
<p>contactpersoon: <b><?= htmlspecialchars($leverancier['ContactPersoon']) ?></b></p>
<p>leverancier nr: <b><?= htmlspecialchars($leverancier['LeverancierNummer']) ?></b></p>
<p>mobiel: <b><?= htmlspecialchars($leverancier['Mobiel']) ?></b></p>

<p><b>dit bedrijf heeft tot nu toe geen producten geleverd aan jamin</b></p>
<p>je wordt automatisch teruggestuurd…</p>

<p>
  <a href="<?= $base ?>/leveranciers">terug</a> |
  <a href="<?= $base ?>/">home</a>
</p>

</body>
</html>
