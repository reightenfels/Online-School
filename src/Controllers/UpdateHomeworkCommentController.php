<?php
namespace app\src\Controllers;

use \app\src\Services\User\Homeworks\UserHomeworksService;

class UpdateHomeworkCommentController extends MainController {
    public function __construct (
        private UserHomeworksService $userHomeworksService
    ) {}

    public function index (): void {
        $this->validate();

        $comment = sanitize_text_field( $_POST['comment'] );
        $homeworkId = sanitize_text_field( $_POST['homeworkId'] );

        $this->userHomeworksService->updateComment($homeworkId, $comment);

        wp_send_json_success('Обновление прошло успешно', 200);
    }

    public function validate (): void {
        if (check_ajax_referer( 'admin_add_homework_comments_nonce', 'nonce', false ) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('comment');

        $this->checkParam('homeworkId');
    }
}
?>