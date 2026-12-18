<?php declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;
use PDOException;

final class UserController
{
    public function __construct(private UserRepository $users) {}

    public function index(): void
    {
        $users = $this->users->findAll();
        require APP_ROOT . '/app/Views/users/index.php';
    }

    public function show(int $id): void
    {
        $user = $this->users->findById($id);
        if ($user === null) {
            http_response_code(404);
            echo 'Пользователь не найден';
            return;
        }
        require APP_ROOT . '/app/Views/users/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));

            if ($name === '') {
                $errors[] = 'Введите имя.';
            } elseif (mb_strlen($name) > 50) {
                $errors[] = 'Имя не должно быть длиннее 50 символов.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Введите корректный email.';
            } elseif (mb_strlen($email) > 50) {
                $errors[] = 'Email не должен быть длиннее 50 символов.';
            }

            if (!$errors) {
                try {
                    $this->users->create($name, $email);
                    header('Location: index.php');
                    exit;
                } catch (PDOException $exception) {
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'Пользователь с таким email уже существует.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        require APP_ROOT . '/app/Views/users/create.php';
    }
}