<?php
namespace app\src\Services\User\Modules\UnlockTime\Strategy\Factory;

use \app\src\Services\User\Modules\UnlockTime\Strategy\Strategies\UnlockAfterPrevHomeworkAccepted;
use \app\src\Services\User\Modules\UnlockTime\Strategy\Strategies\UnlockAfterPrevOpened;
use \app\src\Services\User\Modules\UnlockTime\Strategy\Strategies\UnlockAfterStartCourse;
use \app\src\Services\User\Modules\UnlockTime\Strategy\Strategies\UnlockTimeOpened;
use \app\src\Repositories\UserProgress\UserProgressRepository;

class UnlockTimeStrategyFactory {
    private array $strategies;

    public function __construct () {
        $this->strategies = [
            'n_days_after_prev_opened' => new UnlockAfterPrevOpened(new UserProgressRepository()),
            'n_days_after_prev_homework_accepted' => new UnlockAfterPrevHomeworkAccepted(new UserProgressRepository()),
            'n_days_after_start_course' => new UnlockAfterStartCourse(new UserProgressRepository()),
            'opened' => new UnlockTimeOpened()
        ];
    }

    public function getStrategy (string $unlockType) {
        if (isset($this->strategies[$unlockType])) {
            return $this->strategies[$unlockType];
        }
        else {
            throw new \InvalidArgumentException('Неизвестный вариант открытия модуля');
        }
    }
}
?>