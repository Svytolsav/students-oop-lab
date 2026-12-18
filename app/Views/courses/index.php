<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Каталог курсов</h1>
<p>
    <a class="button" href="?action=course_create">Добавить курс</a>
    <a class="button" href="index.php">К списку пользователей</a>
</p>

<?php if ($courses === []): ?>
    <p>Курсов пока нет.</p>
<?php else: ?>
    <?php foreach ($courses as $course): ?>
        <article style="border-bottom: 1px solid #ccc; padding: 10px 0;">
            <h2>
                <a href="?action=course_show&amp;id=<?= e($course->getId()) ?>">
                    <?= e($course->getTitle()) ?>
                </a>
            </h2>
            <p>Стоимость: <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</p>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>
