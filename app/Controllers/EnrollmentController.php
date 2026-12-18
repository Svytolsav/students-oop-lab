<?php declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use DomainException;

final class EnrollmentController
{
    public function __construct(
        private EnrollmentRepository $enrollments,
        private UserRepository $users,
        private CourseRepository $courses
    ) {}

    public function userEnrollments(int $userId): void
    {
        $user = $this->users->findById($userId);
        if ($user === null) {
            http_response_code(404);
            echo 'Пользователь не найден';
            return;
        }

        $userEnrollments = $this->enrollments->findByUserId($userId);
        $allCourses = $this->courses->findAll();
        $coursesById = [];
        foreach ($allCourses as $course) {
            $coursesById[(int) $course->getId()] = $course;
        }

        $flashError = $_SESSION['enroll_error'] ?? null;
        unset($_SESSION['enroll_error']);

        require APP_ROOT . '/app/Views/users/show.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $userId = max(0, (int) ($_POST['user_id'] ?? 0));
        $courseId = max(0, (int) ($_POST['course_id'] ?? 0));

        if ($this->users->findById($userId) === null || $this->courses->findById($courseId) === null) {
            $_SESSION['enroll_error'] = 'Пользователь или курс не найден.';
            header('Location: index.php');
            exit;
        }

        try {
            $this->enrollments->create($userId, $courseId);
        } catch (DomainException $e) {
            $_SESSION['enroll_error'] = $e->getMessage();
        }

        header('Location: index.php?action=show&id=' . $userId);
        exit;
    }
}
