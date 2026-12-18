<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1><?= e($course->getTitle()) ?></h1>
<p><strong>ID курса:</strong> <?= e($course->getId()) ?></p>
<p><strong>Описание:</strong> <?= e($course->getDescription() ?? 'Описание отсутствует') ?></p>
<p><strong>Стоимость:</strong> <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</p>
<p><strong>Создан:</strong> <?= e($course->getCreatedAt() ?? '—') ?></p>

<h2>Записи на этот курс (<?= count($courseEnrollments) ?>)</h2>
<?php if ($courseEnrollments === []): ?>
    <p>На этот курс ещё никто не записан.</p>
<?php else: ?>
    <ul class="user-list">
        <?php foreach ($courseEnrollments as $enrollment): ?>
            <li class="user-list__item">
                <span>
                    Запись #<?= e($enrollment->getId()) ?> —
                    Пользователь ID: <a href="?action=show&amp;id=<?= e($enrollment->getUserId()) ?>"><?= e($enrollment->getUserId()) ?></a>
                </span>
                <span class="user-list__email">
                    статус: <strong><?= e($enrollment->getStatus()) ?></strong>,
                    дата: <?= e($enrollment->getEnrolledAt() ?? '—') ?>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p><a href="?action=courses">Назад к каталогу курсов</a></p>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>
