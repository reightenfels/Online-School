<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Context;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Abstract\UnlockAbstractStrategy;
use \app\src\Models\UserProgress\UserProgressModel;
use \app\src\Models\Course\Base\AbstractCourse;

class UnlockTimeContext {
    function __construct (private UnlockAbstractStrategy $strategy) {}

    public function getComputedTime (AbstractCourse $course, int $moduleId, int $days, int $userId): false | int {
        return $this->strategy->getComputedTime($course, $moduleId, $days, $userId);
    }
}
?>