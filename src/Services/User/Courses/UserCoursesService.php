<?php
namespace app\src\Services\User\Courses;

use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Repositories\UserCourses\Interfaces\IUserCoursesRepository;
use \app\src\Views\Course\Service\CourseRenderService;
use \app\src\Models\Course\Base\AbstractCourse;
use \app\src\Services\User\Modules\UnlockTime\UnlockModuleService;

class UserCoursesService {
    function __construct (
        private IUserProgressRepository $userProgressRepository,
        private IUserCoursesRepository $userCoursesRepository,
    ) {}

    public function isCourseInProgress (int $courseId, int $firstModuleId, int $userId): bool {
        $firstModuleProgress = $this->userProgressRepository->getProgressDataByModuleId($userId, $firstModuleId, $courseId);

        if ($firstModuleProgress) {
            return true;
        }
        else {
            return false;
        }
    }

    public function createUserProgressIfNotExists (int $courseId, int $userId): void {
        $courseObj = AbstractCourse::getInstance($courseId);
        $firstModuleId = $courseObj->getFirstModuleId();

        if ($firstModuleId) {
            if (!$this->isCourseInProgress($courseId, $firstModuleId, $userId)) {
                $userUnlockModuleService = new UnlockModuleService($this->userProgressRepository);

                $userUnlockModuleService->unlockModule($courseObj->getId(), $firstModuleId, $userId);
            }
        }

        else {
            error_log('Не найден первый модуль у курса');
        }
    }

    public function markCourseAsCompleted (int $courseId, int $userId): void {
        $userCoursesList = $this->userCoursesRepository->getCoursesAcfList($userId);

        foreach ($userCoursesList as $key => $course) {
            if ($course['kurs'] == $courseId) {
                $userCoursesList[$key]['projden'] = 1;
            }
        }

        \update_field('dostupnye_kursy', $userCoursesList, 'user_' . $userId);
    }

    public function appendCourse (int $userId, int $courseId, int $isPaid, int $isCompleted): bool {
        return $this->userProgressRepository->appendCourse($userId, $courseId, $isPaid, $isCompleted);
    }

    public function removeCourse (int $userId, int $courseId): bool {
        return $this->userProgressRepository->removeCourse($userId, $courseId);
    }

    public function makeCoursePaided (int $userId, int $courseId): bool {
        return $this->userProgressRepository->makeCoursePaided($userId, $courseId);
    }

    public function makeCourseCompleted (int $userId, int $courseId): bool {
        return $this->userCoursesRepository->makeCourseCompleted($userId, $courseId);
    }

    public function makeCourseUncompleted (int $userId, int $courseId): bool {
        return $this->userCoursesRepository->makeCourseUncompleted($userId, $courseId);
    }
}
?>