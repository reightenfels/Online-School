<?php
namespace app\src\Services\User\Modules\UnlockTime;

use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Services\User\Modules\Status\ModuleStatusService;
use \app\src\Models\UserProgress\UserProgressModel;

class UnlockModuleService {
    function __construct (
        private IUserProgressRepository $userProgressRepository,
    ) {}

    public function unlockModule (int $courseId, int $moduleId, int $userId): int {
        $userProgressModel = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        if ($userProgressModel == NULL) {
            $userProgressModel = UserProgressModel::builder()
                            ->setUserId($userId)
                            ->setCourseId($courseId)
                            ->setModuleId($moduleId)
                            ->setModuleStatus('Открыт')
                            ->setDateOfStart(date('Y-m-d H:i'))
                            ->build();

            $insertId = $this->userProgressRepository->insert($userProgressModel);

            return $insertId;
        }

        else {
            $this->userProgressRepository->updateStatus($userProgressModel->getId(), 'Открыт');

            return $userProgressModel->getId();
        }
    }

    public function unlockIfNot (int $courseId, int $moduleId, int $userId): false | int {
        $row = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        if ($row == NULL) {
            return $this->unlockModule($courseId, $moduleId, $userId);
        }
        else {
            return false;
        }
    }
}
?>