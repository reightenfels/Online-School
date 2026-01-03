<?php
namespace app\src\Controllers;

use \app\src\Services\User\Modules\UnlockTime\UnlockModuleService;

class AdminOpenUserModuleController extends MainController {
    public function __construct (
        private UnlockModuleService $unlockModuleService
    ) {}

    public function index (): void {
        $this->validate();

        $userId = sanitize_text_field($_POST['userId']);
        $moduleId = sanitize_text_field($_POST['moduleId']);
        $courseId = sanitize_text_field($_POST['courseId']);

        $this->unlockModuleService->unlockModule($courseId, $moduleId, $userId);

        wp_send_json_success([
            'message' => 'Модуль успешно открыт'
        ], 200);
    }

    public function validate (): void {
        if (check_ajax_referer('admin_open_user_module_nonce', 'nonce', false) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('userId');

        $this->checkParam('moduleId');

        $this->checkParam('courseId');
    }
}
?>