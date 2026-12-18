<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

$e = static fn ($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$message = $message ?? '';
$type = $type ?? '';
$montant = $montant ?? null;
?>
<?php if ($message !== ''): ?>
<p><?= $e($message) ?></p>
<?php endif; ?>
<?php if ($type === 'succes' && $montant !== null): ?>
<p><?= $e(number_format((int) $montant, 0, '', ' ')) ?> Ar</p>
<?php endif; ?>
</body>
</html>