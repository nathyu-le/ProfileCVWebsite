<?php
require __DIR__.'/content.php';
http_response_code(404);
?>
<!doctype html>
<html lang="en" style="<?= themeVars() ?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>404 · <?= t('name') ?></title>
<link rel="icon" href="<?= artwork('favicon') ?>">
<link rel="stylesheet" href="<?= asset('/assets/site.css') ?>"></head>
<body><main class="wrap"><img class="logo" alt="<?= t('name') ?>" src="<?= artwork('logo') ?>">
<h1 class="heading-2">404 · <?= t('missingPage') ?></h1>
<a class="pill dark" href="/"><?= t('home') ?></a></main></body></html>
