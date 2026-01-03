<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Strategies;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Abstract\UnlockAbstractStrategy;
use \app\src\Models\UserProgress\UserProgressModel;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Models\Course\Base\AbstractCourse;

class UnlockAfterPrevHomeworkAccepted extends UnlockAbstractStrategy {
    function __construct (
        private IUserProgressRepository $userProgressRepository
    ) {}

    public function getComputedTime (AbstractCourse $course, int $moduleId, int $days, int $userId): false | int {
        $userProgressPrevModuleModel = $this->userProgressRepository->getProgressDataByModuleId($userId, $course->getPrevModuleId($moduleId), $course->getId());

        if ($userProgressPrevModuleModel) {
            $prevModuleDateOfHomeworkAccepted = $userProgressPrevModuleModel->getDateOfHomeworkAccept();

            if ($prevModuleDateOfHomeworkAccepted == NULL && strtotime($prevModuleDateOfHomeworkAccepted) == false) {
                return false;
            }

            $daysToOpenModule = $this->computeDiffDays($days, $prevModuleDateOfHomeworkAccepted);

            return $daysToOpenModule;
        }

        else {
            return false;
        }
    }
}
?>