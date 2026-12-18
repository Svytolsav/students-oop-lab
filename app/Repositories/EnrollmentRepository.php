<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\Enrollment;
use DomainException;
use InvalidArgumentException;
use PDO;
use PDOException;

final class EnrollmentRepository
{
    public const STATUSES = ['active', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo) {}

    public function create(int $userId, int $courseId): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO enrollments (user_id, course_id)
             VALUES (:user_id, :course_id)'
        );

        try {
            $stmt->execute(['user_id' => $userId, 'course_id' => $courseId]);
        } catch (PDOException $exception) {
            $driverCode = (int) ($exception->errorInfo[1] ?? 0);
            if ($driverCode === 1062) {
                throw new DomainException(
                    'Пользователь уже записан на этот курс.'
                );
            }
            if ($driverCode === 1452) {
                throw new DomainException('Пользователь или курс не найден.');
            }
            throw $exception;
        }

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?Enrollment
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? Enrollment::fromArray($row) : null;
    }

    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments WHERE user_id = :user_id
             ORDER BY enrolled_at DESC, id DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $this->toObjects($stmt->fetchAll());
    }

    public function findByCourseId(int $courseId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status
             FROM enrollments WHERE course_id = :course_id
             ORDER BY enrolled_at DESC, id DESC'
        );
        $stmt->execute(['course_id' => $courseId]);
        return $this->toObjects($stmt->fetchAll());
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Недопустимый статус записи.');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE enrollments SET status = :status WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'status' => $status]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM enrollments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function toObjects(array $rows): array
    {
        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $rows
        );
    }
}