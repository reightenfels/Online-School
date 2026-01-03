<?php
namespace app\src\Views\Module\Service;

use \app\src\Services\User\Modules\Status\ModuleStatusService;
use \app\src\Models\Module\Module;
use \app\src\Models\Course\Base\AbstractCourse;
use \app\src\Services\User\Modules\UnlockTime\UnlockModuleService;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Repositories\Homework\Interfaces\IHomeworkRepository;
use \app\src\Repositories\AdminHomeworkNotification\AdminHomeworkNotificationRepository;

class ModuleRenderService {
    function __construct (
        private ModuleStatusService $moduleStatusService,
        private UnlockModuleService $unlockModuleService,
        private IUserProgressRepository $userProgressRepository,
        private IHomeworkRepository $homeworkRepository
    ) {}

    public function renderModuleMiniCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Module/Templates/miniCardTemplate.php');
    }

    public function adminRenderModuleMiniCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Module/Templates/admin/miniCardTemplate.php');
    }

    public function includeModulePageTemplate (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Module/Templates/modulePageTemplate.php');
    }

    public function adminIncludeModulePageTemplate (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Module/Templates/admin/modulePageTemplate.php');
    }

    public function renderCourseModulesAndComputeStatus (int $courseId, int $userId): void {
        $course = AbstractCourse::getInstance($courseId);
        $modules = $course->getModules();
        
        foreach ($modules as $key => $module) {
            $status = $this->moduleStatusService->getStatus(
                $courseId, 
                $module->getID(), 
                $module->getUnlockType(), 
                $module->getDaysToOpen(), 
                $userId
            );

            if ($status == 'Открыт') {
                $this->unlockModuleService->unlockIfNot($courseId, $module->getID(), $userId);
            }

            $params = [
                'iconUrl' => $this->moduleStatusService->getStatusIconUrlByRusName($status),
                'status' => $status,
                'title' => $module->getTitle(),
                'countNumber' => $key + 1,
                'courseId' => $courseId,
                'moduleId' => $module->getID()
            ];

            $this->renderModuleMiniCard($params);
        }
    }

    public function adminRenderCourseModulesAndComputeStatus (int $courseId, int $userId): void {
        $course = AbstractCourse::getInstance($courseId);
        $modules = $course->getModules();

        foreach ($modules as $key => $module) {
            $status = $this->moduleStatusService->getStatus(
                $courseId, 
                $module->getID(), 
                $module->getUnlockType(), 
                $module->getDaysToOpen(), 
                $userId
            );

            if ($status == 'Открыт') {
                $this->unlockModuleService->unlockIfNot($courseId, $module->getID(), $userId);
            }

            $homeworkNotificationRepository = new AdminHomeworkNotificationRepository();
            $homeworksNotifications = $homeworkNotificationRepository->getAllNewUserHomeworks($userId);

            $notViewedHomeworksCount = 0;

            if (isset($homeworksNotifications) && is_array($homeworksNotifications) && !empty($homeworksNotifications)) {
                foreach ($homeworksNotifications as $notification) {
                    if ($notification['course_id'] == $courseId && $notification['module_id'] == $module->getID()) {
                        $notViewedHomeworksCount++;
                    }
            }
            }
            

            $params = [
                'iconUrl' => $this->moduleStatusService->getStatusIconUrlByRusName($status),
                'status' => $status,
                'title' => $module->getTitle(),
                'countNumber' => $key + 1,
                'courseId' => $courseId,
                'moduleId' => $module->getID(),
                'userId' => $userId,
                'notViewedHomeworksCount' => $notViewedHomeworksCount
            ];

            $this->adminRenderModuleMiniCard($params);
        }
    }

    public function renderModulePage (int $courseId, int $moduleId, int $userId): void {
        $course = AbstractCourse::getInstance($courseId);

        $module = $course->getModuleById($moduleId);

        if (!$module) {
            throw new \Exception('Модуль не найден');
        }

        $status = $this->moduleStatusService->getStatus(
                $courseId, 
                $module->getID(), 
                $module->getUnlockType(), 
                $module->getDaysToOpen(), 
                $userId
            );

        $userProgress = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        $params = [ 
            'courseId' => $courseId,
            'moduleId' => $moduleId,
            'countNumber' => $course->getModuleCountNumber($moduleId),
            'title' => $module->getTitle(),
            'status' => $status,
            'videoUrl' => $module->getVideoUrl(),
            'videoPreviewUrl' => $module->getVideoPreviewUrl(),
            'videoTitle' => $module->getVideoTitle(),
            'files' => $module->getFiles(),
            'userProgressId' => $userProgress->getId()
        ];

        $this->includeModulePageTemplate($params);
    }

    public function adminRenderModulePage (int $courseId, int $moduleId, int $userId): void {
        $course = AbstractCourse::getInstance($courseId);

        $module = $course->getModuleById($moduleId);

        if (!$module) {
            throw new \Exception('Модуль не найден');
        }

        $status = $this->moduleStatusService->getStatus(
                $courseId, 
                $module->getID(), 
                $module->getUnlockType(), 
                $module->getDaysToOpen(), 
                $userId
            );

        $userProgress = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        $params = [ 
            'courseId' => $courseId,
            'moduleId' => $moduleId,
            'countNumber' => $course->getModuleCountNumber($moduleId),
            'title' => $module->getTitle(),
            'status' => $status,
            'videoUrl' => $module->getVideoUrl(),
            'videoPreviewUrl' => $module->getVideoPreviewUrl(),
            'videoTitle' => $module->getVideoTitle(),
            'files' => $module->getFiles(),
            'userProgressId' => $userProgress->getId(),
            'userId' => $userId
        ];

        $this->adminIncludeModulePageTemplate($params);
    }
}
?>