<?php require APP_ROOT . '/app/Views/layout/header.php'; ?>
<h1>Карточка пользователя</h1>
<p><strong>ID:</strong> <?= e($user->getId()) ?></p>
<p><strong>Имя:</strong> <?= e($user->getName()) ?></p>
<p><strong>Email:</strong> <?= e($user->getEmail()) ?></p>

<hr>
<h2>Записи пользователя на курсы</h2>

<?php if (!empty($flashError)): ?>
    <p style="color: red;"><?= e($flashError) ?></p>
<?php endif; ?>

<?php if ($userEnrollments === []): ?>
    <p>Пользователь пока не записан ни на один курс.</p>
<?php else: ?>
    <ul class="user-list">
        <?php foreach ($userEnrollments as $enrollment): ?>
            <?php $cId = $enrollment->getCourseId(); ?>
            <li class="user-list__item">
                <span>
                    Курс:
                    <?php if (isset($coursesById[$cId])): ?>
                        <a href="?action=course_show&amp;id=<?= e($cId) ?>">
                            <?= e($coursesById[$cId]->getTitle()) ?>
                        </a>
                    <?php else: ?>
                        ID #<?= e($cId) ?>
                    <?php endif; ?>
                </span>
                <span class="user-list__email">
                    статус: <strong><?= e($enrollment->getStatus()) ?></strong>
                    (<?= e($enrollment->getEnrolledAt() ?? '—') ?>)
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h3>Записать на курс</h3>
<form method="post" action="?action=enroll">
    <input type="hidden" name="user_id" value="<?= e($user->getId()) ?>">
    <p>
        <label>Выберите курс:<br>
            <select name="course_id" required>
                <?php foreach ($allCourses as $course): ?>
                    <option value="<?= e($course->getId()) ?>">
                        <?= e($course->getTitle()) ?> (<?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </p>
    <button class="button" type="submit">Записать</button>
</form>

<p>
    <a href="index.php">Назад к списку пользователей</a> |
    <a href="?action=courses">Каталог курсов</a>
</p>
<?php require APP_ROOT . '/app/Views/layout/footer.php'; ?>
