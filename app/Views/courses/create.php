<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Добавить курс</h1>

<?php foreach ($errors as $error): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" action="?action=course_create">
    <p>
        <label>Название курса:<br>
            <input type="text" name="title" value="<?= e($title) ?>" required>
        </label>
    </p>
    <p>
        <label>Описание:<br>
            <textarea name="description" rows="4" cols="40"><?= e($description) ?></textarea>
        </label>
    </p>
    <p>
        <label>Стоимость (руб.):<br>
            <input type="number" step="0.01" min="0" name="price" value="<?= e($price) ?>" required>
        </label>
    </p>
    <button class="button" type="submit">Сохранить курс</button>
</form>

<p><a href="?action=courses">Назад к каталогу курсов</a></p>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>
