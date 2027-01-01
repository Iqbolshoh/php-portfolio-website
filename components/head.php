<?php
// Expects $pageTitle and optionally $pageDescription from the including page.
$pageDescription = $pageDescription ?? 'Iqbolshoh portfoliosi: loyihalar, texnologiyalar va boğlaniş.';
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Portfolio · Iqbolshoh | <?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>" />
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<link rel="stylesheet" href="<?= e($assetBase ?? '.') ?>/assets/style.css">
