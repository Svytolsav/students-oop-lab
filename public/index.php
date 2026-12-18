<?php declare(strict_types=1);

use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\UserController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;

require_once dirname(__DIR__) . '/core.php';

$userRepository = new UserRepository($pdo);
$courseRepository = new CourseRepository($pdo);
$enrollmentRepository = new EnrollmentRepository($pdo);

$userController = new UserController($userRepository);
$courseController = new CourseController($courseRepository, $enrollmentRepository);
$enrollmentController = new EnrollmentController(
    $enrollmentRepository,
    $userRepository,
    $courseRepository
);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'show':
        $enrollmentController->userEnrollments(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'create':
        $userController->create();
        break;
    case 'courses':
        $courseController->index();
        break;
    case 'course_show':
        $courseController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'course_create':
        $courseController->create();
        break;
    case 'enroll':
        $enrollmentController->store();
        break;
    default:
        $userController->index();
}
