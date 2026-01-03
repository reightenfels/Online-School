<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Abstract;

use \app\src\Models\Course\Base\AbstractCourse;

abstract class UnlockAbstractStrategy {
    public abstract function getComputedTime (AbstractCourse $course, int $moduleId, int $days, int $userId): false | int;

    protected function computeDiffDays (int $days, string $date): int {
        return $days - (new \DateTime())->diff(new \DateTime($date))->days;
    }
}
?>