<?php declare(strict_types=1);

namespace App\Models;

final class Enrollment
{
    public function __construct(
        private ?int $id,
        private int $userId,
        private int $courseId,
        private ?string $enrolledAt,
        private string $status
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            (int) $row['id'],
            (int) $row['user_id'],
            (int) $row['course_id'],
            isset($row['enrolled_at']) ? (string) $row['enrolled_at'] : null,
            (string) $row['status']
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getCourseId(): int { return $this->courseId; }
    public function getEnrolledAt(): ?string { return $this->enrolledAt; }
    public function getStatus(): string { return $this->status; }
}