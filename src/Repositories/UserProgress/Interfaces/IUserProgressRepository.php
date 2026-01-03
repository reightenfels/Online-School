<?php
namespace app\src\Repositories\UserProgress\Interfaces;

use \app\src\Models\UserProgress\UserProgressModel;

interface IUserProgressRepository {
    public function getProgressDataByModuleId (int $userId, int $moduleId, int $courseId): ?UserProgressModel;
    public function insert (UserProgressModel $userProgressModel): int;
    public function updateStatus (int $userProgressId, string $status): void;
    public function getById (int $userProgressId): ?UserProgressModel;
    public function updateDateOfHomeworkAccepted (int $userProgressId, string $date): void;
    public function getAllProgressByCourseId (int $userId, int $courseId): ?array;
}
?>