<?php
namespace app\src\Services\User\Modules\Status;

use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Services\User\Modules\UnlockTime\UnlockTimeService;
use \app\src\Config\Module\ModuleStatusConfig;

class ModuleStatusService {
    function __construct (
        private IUserProgressRepository $userProgressRepository,
        private UnlockTimeService $unlockTimeService,
        private ModuleStatusConfig $moduleStatusConfig
    ) {}

    public function getStatus (int $courseId, int $moduleId, string $unlockType, int $days, int $userId): ?string {
        $progress = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        if ($progress == NULL) {
            // Может вернуть "Открыт" если кол-во дней до открытия <= 0
            return $this->unlockTimeService->getStatusDaysToUnlock($courseId, $moduleId, $unlockType, $days, $userId);
        }
        else {
            return $progress->getModuleStatus();
        }
    }

    public function getStatusIconUrlByRusName (string $status): ?string {
        foreach ($this->moduleStatusConfig->statusModulesData as $statusElem) {
            if ($statusElem['title'] == $status) {
                return $statusElem['iconUrl'];
            }
        }

        return $this->getStatusLockedIconUrl();
    }

    public function getStatusLockedIconUrl (): string {
        return $this->moduleStatusConfig->statusModulesData['locked']['iconUrl'];
    }
}
?>