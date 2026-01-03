<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Strategies;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Abstract\UnlockAbstractStrategy;
use \app\src\Models\UserProgress\UserProgressModel;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Models\Course\Base\AbstractCourse;

class UnlockAfterStartCourse extends UnlockAbstractStrategy {
    function __construct (
        private IUserProgressRepository $userProgressRepository
    ) {}

    public function getComputedTime (AbstractCourse $course, int $moduleId, int $days, int $userId): false | int {
        $userProgressFirstModuleModel = $this->userProgressRepository->getProgressDataByModuleId($userId, $course->getFirstModuleId(), $course->getId());

        if ($userProgressFirstModuleModel) {
            $firstModuleDateStart = $userProgressFirstModuleModel->getDateOfStart();

            if ($firstModuleDateStart == NULL && strtotime($firstModuleDateStart) == false) {
                return false;
            }

            $daysToOpenModule = $this->computeDiffDays($days, $firstModuleDateStart);

            return $daysToOpenModule;
        }

        else {
            return false;
        }
    }
}
?>