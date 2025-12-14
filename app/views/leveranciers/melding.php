<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>melding</title>
  <meta http-equiv="refresh" content="4;url=<?= htmlspecialchars($base) ?>/leveranciers">
</head>
<body>

<h2>melding</h2>
<p><?= htmlspecialchars($message ?? 'er is iets misgegaan') ?></p>
<p>je wordt automatisch teruggestuurd…</p>

<p><a href="<?= $base ?>/leveranciers">terug</a></p>

</body>
</html>
