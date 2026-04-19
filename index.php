<?php
$hostname = gethostname();
$time     = date('Y-m-d H:i:s T');
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <title>test.devdev.se</title>
  <style>
    body { font-family: monospace; background: #0f0f0f; color: #ccc; display: flex;
           justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .card { border: 1px solid #333; padding: 2rem 3rem; border-radius: 6px; }
    h1 { color: #DA627D; margin: 0 0 1rem; }
    p  { margin: 0.3rem 0; }
    span { color: #86BBD8; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Hello World</h1>
    <p>Domän:    <span>test.devdev.se</span></p>
    <p>PHP:      <span><?= PHP_VERSION ?></span></p>
    <p>Host:     <span><?= htmlspecialchars($hostname) ?></span></p>
    <p>Tid:      <span><?= $time ?></span></p>
  </div>
</body>
</html>
