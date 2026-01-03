<?php
namespace app\src\Repositories\Homework\Interfaces;

use \app\src\Models\Homework\HomeworkModel;

interface IHomeworkRepository {
    public function getHomeworkByStudentProgressId (int $studentProgressId): ?array;
    public function getHomeworkById (int $homeworkId): ?HomeworkModel;
    public function insert (HomeworkModel $homeworkModel): int;
    public function delete (int $homeworkId): void;
    public function updateStatus (int $homeworkId, string $status): void;
    public function updateComment (int $homeworkId, string $comment): void;
}
?>