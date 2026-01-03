<?php
namespace app\src\Controllers;

use \app\src\Services\User\Homeworks\UserHomeworksService;
use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Services\User\Courses\UserCoursesService;

class AdminChangeHomeworkStatusController extends MainController {
    public function __construct (
        private UserHomeworksService $userHomeworkService,
        private IUserProgressRepository $userProgressRepository,
        private UserCoursesService $userCoursesService
    ) {}

    public function index (): void {
        $this->validate();

        $userId = sanitize_text_field( $_POST['userId'] );
        $homeworkId = sanitize_text_field( $_POST['homeworkId'] );
        $status = sanitize_text_field( $_POST['status'] );
        $courseId = sanitize_text_field( $_POST['courseId'] );

        $this->userHomeworkService->updateStatus($homeworkId, $status);

        $homeworkModel = $this->userHomeworkService->getHomeworkById($homeworkId);

        $userProgressId = $homeworkModel->getStudentProgressId();

        if ($status == 'Принято') {
            $this->userProgressRepository->updateDateOfHomeworkAccepted($userProgressId, date('Y-m-d H:i'));
            $this->userProgressRepository->updateStatus($userProgressId, 'Задание проверено');

            $allProgressArr = $this->userProgressRepository->getAllProgressByCourseId($userId, $courseId);

            foreach ($allProgressArr as $progressModel) {
                $userProgressId = $progressModel->getId();

                if (!$this->userHomeworkService->hasNotAcceptedHomeworks($userProgressId)) {
                    $this->userCoursesService->makeCourseCompleted($userId, $courseId);
                }
            }
        }
        elseif ($status == 'Отклонено') {
            $this->userProgressRepository->updateDateOfHomeworkAccepted($userProgressId, NULL);
            $this->userProgressRepository->updateStatus($userProgressId, 'Задание отклонено');

            $this->userCoursesService->makeCourseUncompleted($userId, $courseId);
        }
        else {
            $this->userProgressRepository->updateDateOfHomeworkAccepted($userProgressId, NULL);
            $this->userProgressRepository->updateStatus($userProgressId, 'Открыт');
            
            $this->userCoursesService->makeCourseUncompleted($userId, $courseId);
        }

        wp_send_json_success([
            'message' => 'Обновлено успешно'
        ], 200);
    }

    public function validate (): void {
        if (check_ajax_referer( 'admin_change_homework_nonce', 'nonce', false ) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('userId');

        $this->checkParam('homeworkId');

        $this->checkParam('status');

        $this->checkParam('courseId');
    }
}
?>