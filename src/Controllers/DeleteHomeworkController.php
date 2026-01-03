<?php
namespace app\src\Controllers;

use \app\src\Services\User\Homeworks\UserHomeworksService;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Repositories\AdminHomeworkNotification\Interfaces\IAdminHomeworkNotificationRepository;

class DeleteHomeworkController extends MainController {
    public function __construct (
        private UserHomeworksService $userHomeworkService,
        private IUserProgressRepository $userProgressRepository,
        private IAdminHomeworkNotificationRepository $homeworkNotificationRepository
    ) {}

    public function index (): void {
        $this->validate();

        $userId = sanitize_text_field($_POST['userId']);
        $moduleId = sanitize_text_field($_POST['moduleId']);
        $courseId = sanitize_text_field($_POST['courseId']);
        $homeworkId = sanitize_text_field($_POST['homeworkId']);

        $userProgressModel = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        if (!$userProgressModel) {
            $this->error('Нет прогресса обучения по данному пользователю и модулю');
        }

        $userProgressId = $userProgressModel->getId();

        $this->userHomeworkService->deleteHomework($homeworkId);

        $this->homeworkNotificationRepository->delete($homeworkId);

        $html = $this->getHomeworksHtml($userProgressId);

        wp_send_json_success([
            'message' => 'ДЗ успешно удалено',
            'html' => $html
        ], 200);
    }

    public function getHomeworksHtml (int $userProgressId): string {
        $homeworkRenderService = new \app\src\Views\Module\Service\HomeworkRenderService(
            new \app\src\Repositories\Homework\HomeworkRepository()
        );

        ob_start();
        $homeworkRenderService->renderHomeworksCardsList($userProgressId);
        $html = ob_get_clean();

        return $html;
    }

    public function validate (): void {
        \check_ajax_referer( 'delete_homework_nonce', 'nonce', true );

        $this->checkParam('homeworkId');

        $this->checkParam('courseId');

        $this->checkParam('moduleId');

        $this->checkParam('userId');
    }
}
?>