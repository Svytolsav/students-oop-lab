<?php declare(strict_types=1);

use App\Controllers\UserController;
use App\Repositories\UserRepository;

require_once dirname(__DIR__) . '/core.php';

$repository = new UserRepository($pdo);
$controller = new UserController($repository);
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'show':
        $controller->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'create':
        $controller->create();
        break;
    default:
        $controller->index();
}