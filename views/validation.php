<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php


if (($type ?? '') === 'erreur' && !empty($message)): ?>
<p><?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
</body>
</html>