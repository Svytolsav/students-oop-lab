<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Список пользователей</h1>
<p>
    <a class="button" href="?action=create">Добавить пользователя</a>
    <a class="button" href="?action=courses">Каталог курсов</a>
</p>
<ul class="user-list">
<?php foreach ($users as $user): ?>
    <li class="user-list__item">
        <a href="?action=show&amp;id=<?= e($user->getId()) ?>">
            <?= e($user->getName()) ?>
        </a>
        <span class="user-list__email"><?= e($user->getEmail()) ?></span>
    </li>
<?php endforeach; ?>
</ul>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>
