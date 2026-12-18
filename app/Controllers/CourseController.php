<?php declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;

final class CourseController
{
    public function __construct(
        private CourseRepository $courses,
        private EnrollmentRepository $enrollments
    ) {}

    public function index(): void
    {
        $courses = $this->courses->findAll();
        require APP_ROOT . '/app/Views/courses/index.php';
    }

    public function show(int $id): void
    {
        $course = $this->courses->findById($id);
        if ($course === null) {
            http_response_code(404);
            echo 'Курс не найден';
            return;
        }

        $courseEnrollments = $this->enrollments->findByCourseId($id);
        require APP_ROOT . '/app/Views/courses/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $description = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $priceRaw = str_replace(',', '.', trim((string) ($_POST['price'] ?? '')));

            if ($title === '') {
                $errors[] = 'Введите название курса.';
            }
            if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
                $errors[] = 'Введите корректную стоимость (неотрицательное число).';
            }

            if ($errors === []) {
                $this->courses->create(
                    $title,
                    $description !== '' ? $description : null,
                    (float) $priceRaw
                );
                header('Location: index.php?action=courses');
                exit;
            }
        }

        require APP_ROOT . '/app/Views/courses/create.php';
    }
}
