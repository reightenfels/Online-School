<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Strategies;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Abstract\UnlockAbstractStrategy;
use \app\src\Models\UserProgress\UserProgressModel;
use \app\src\Models\Course\Base\AbstractCourse;

class UnlockTimeOpened extends UnlockAbstractStrategy {
    public function getComputedTime (AbstractCourse $course, int $moduleId, int $days, int $userId): int | false {
        return 0;
    }
}
?>