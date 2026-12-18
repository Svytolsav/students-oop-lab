<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Добавить пользователя</h1>
<?php foreach ($errors as $error): ?>
    <p class="alert"><?= e($error) ?></p>
<?php endforeach; ?>
<form class="form" method="post" action="?action=create">
    <label>Имя
        <input name="name" maxlength="50" value="<?= e($name) ?>" required>
    </label>
    <label>Email
        <input type="email" name="email" maxlength="50"
               value="<?= e($email) ?>" required>
    </label>
    <button class="button" type="submit">Сохранить</button>
</form>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>