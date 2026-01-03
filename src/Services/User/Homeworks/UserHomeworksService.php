<?php
namespace app\src\Services\User\Homeworks;

use \app\src\Models\Homework\HomeworkModel;
use \app\src\Repositories\Homework\Interfaces\IHomeworkRepository;

class UserHomeworksService {
    public function __construct (
        private IHomeworkRepository $homeworkRepository
    ) {}

    public function createHomework (int $fileId, int $userProgressId, string $status): int {
        $homeworkModel = HomeworkModel::builder()
                            ->setFileId($fileId)
                            ->setStudentProgressId($userProgressId)
                            ->setStatus($status)
                            ->setCreatedAt(current_time('Y-m-d H:i:s'))
                            ->build();

        $insertId = $this->homeworkRepository->insert($homeworkModel);

        return $insertId;
    }

    public function getUserHomeworks (int $userProgressId): ?array {
        return $this->homeworkRepository->getHomeworkByStudentProgressId($userProgressId);
    }

    public function deleteHomework (int $homeworkId): void {
        $homeworkModel = $this->homeworkRepository->getHomeworkById($homeworkId);

        if ($homeworkModel != NULL) {
            $fileId = $homeworkModel->getFileId();

            wp_delete_attachment($fileId, true);

            $this->homeworkRepository->delete($homeworkId);
        }
    }

    public function updateStatus (int $homeworkId, string $status): void {
        $this->homeworkRepository->updateStatus($homeworkId, $status);
    }

    public function getHomeworkById (int $homeworkId): ?HomeworkModel {
        return $this->homeworkRepository->getHomeworkById($homeworkId);
    }

    public function updateComment (int $homeworkId, string $comment): void {
        $this->homeworkRepository->updateComment($homeworkId, $comment);
    }

    public function hasNotAcceptedHomeworks (int $userProgressId): bool {
        $homeworks  = $this->getUserHomeworks($userProgressId);

        foreach ($homeworks as $homework) {
            $status = $homework->getStatus(); 

            if ($status != 'Принято') {
                return true;
            }
        }

        return false;
    }
}
?>