<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Карточка пользователя</h1>
<p>ID: <?= e($user->getId()) ?></p>
<p>Имя: <?= e($user->getName()) ?></p>
<p>Email: <?= e($user->getEmail()) ?></p>
<p><a href="index.php">Назад к списку</a></p>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>