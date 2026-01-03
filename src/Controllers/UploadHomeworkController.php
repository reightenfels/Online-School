<?php
namespace app\src\Controllers;

use \app\src\Services\User\Homeworks\UserHomeworksService;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Repositories\AdminHomeworkNotification\Interfaces\IAdminHomeworkNotificationRepository;

class UploadHomeworkController extends MainController {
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

        $userProgressModel = $this->userProgressRepository->getProgressDataByModuleId($userId, $moduleId, $courseId);

        if (!$userProgressModel) {
            $this->error('Нет прогресса обучения по данному пользователю и модулю');
        }

        $userProgressId = $userProgressModel->getId();
        
        $homeworkFilesIds = $this->uploadToAttachments();
        
        foreach ($homeworkFilesIds as $homeworkId) {
            $homeworkId = $this->userHomeworkService->createHomework($homeworkId, $userProgressId, 'На проверке');

            if ($homeworkId != 0) {
                $this->userProgressRepository->updateStatus($userProgressId, 'На проверке');

                $this->homeworkNotificationRepository->insert($homeworkId);
            }
        }

        $homeworksHtml = $this->getHomeworksHtml($userProgressId);

        $responseData = [
            'message' => 'ДЗ успешно загружено',
            'html' => $homeworksHtml
        ];

        \wp_send_json_success( $responseData, 200 );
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

    public function uploadToAttachments (): array {
        if (empty($_FILES['homeworkFiles'])) {
            return array();
        }

        $attachmentIds = array();

        foreach ($_FILES['homeworkFiles']['name'] as $fileKey => $fileName) {
            $error = $_FILES['homeworkFiles']['error'][$fileKey];

            if ($error != UPLOAD_ERR_OK) {
                continue;
            }

            $name = $_FILES['homeworkFiles']['name'][$fileKey];
            $type = $_FILES['homeworkFiles']['type'][$fileKey];
            $size = $_FILES['homeworkFiles']['size'][$fileKey];
            $tmp_name = $_FILES['homeworkFiles']['tmp_name'][$fileKey];

            $sideloadArr = [
                'name' => $name,
                'type' => $type,
                'size' => $size,
                'tmp_name' => $tmp_name,
                'error' => $error
            ];

            $attachmentId = media_handle_sideload($sideloadArr);

            $attachmentIds[] = $attachmentId;
        }

        return $attachmentIds;
    }

    public function validate (): void {
        if (check_ajax_referer( 'upload_homework_nonce', 'nonce', false ) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('homeworkFiles');

        $this->checkParam('courseId');

        $this->checkParam('moduleId');

        $this->checkParam('userId');
    }
}
?>