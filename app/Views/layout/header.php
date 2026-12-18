<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="site-header__brand" href="index.php"><?= e(APP_NAME) ?></a>
    <nav class="site-nav">
        <a class="site-nav__link" href="index.php">Пользователи</a>
        <a class="site-nav__link" href="index.php?action=create">Добавить пользователя</a>
    </nav>
</header>
<main class="page">