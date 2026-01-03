<?php
namespace app\src\Services\User\Modules\UnlockTime;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Context\UnlockTimeContext;
use \app\src\Models\Course\Base\AbstractCourse;
use \app\src\Models\UserProgress\UserProgressModel;
use \app\src\Services\User\Modules\UnlockTime\Strategy\Factory\UnlockTimeStrategyFactory;
use \app\src\Services\User\Modules\UnlockTime\Match\UnlockTimeMatchService;

class UnlockTimeService {
    function __construct (
        private UnlockTimeStrategyFactory $strategyFactory
    ) {}

    public function getStatusDaysToUnlock (int $courseId, int $moduleId, string $unlockType, int $days, int $userId): string {
        $countDays = $this->getCountDaysToUnlock($courseId, $moduleId, $unlockType, $days, $userId);

        if (is_int($countDays)) {
            if ($countDays <= 0) {
                return 'Открыт';
            }
            else {
                return $this->getNoticeDaysToUnlock($countDays);
            }
        }
        else {
            return $this->getDefaultNoticeDaysToUnlock($unlockType, $days);
        }
    }

    public function getCountDaysToUnlock (int $courseId, int $moduleId, string $unlockType, int $days, int $userId): false | int {
        try {
            $course = AbstractCourse::getInstance($courseId);

            $computeTimeContext = new UnlockTimeContext($this->strategyFactory->getStrategy($unlockType));

            $countDays = $computeTimeContext->getComputedTime($course, $moduleId, $days, $userId);

            return $countDays;
        }
        
        catch (\Exception $e) {
            throw new \Exception($e);
        }
    }

    public function getDefaultNoticeDaysToUnlock (string $unlockType, int $days): string {
        return UnlockTimeMatchService::getMatchDefault($unlockType, $days);
    }

    public function getNoticeDaysToUnlock (int $days): string {
        return UnlockTimeMatchService::getDaysToUnlockString($days);
    }
}
?>