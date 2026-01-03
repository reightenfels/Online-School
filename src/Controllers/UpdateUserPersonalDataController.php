<?php
namespace app\src\Controllers;

use \app\src\Services\User\UserPersonalData\UserPersonalDataService;

class UpdateUserPersonalDataController extends MainController {
    public function __construct (
        private UserPersonalDataService $userPersonalDataService
    ) {}

    public function index (): void {
        $this->validate();

        $params = array_map(function ($elem) {
            return sanitize_text_field($elem);
        }, $_POST);

        $this->userPersonalDataService->update($params);

        wp_send_json_success([
            'message' => 'Данные обновлены успешно'
        ], 200);
    }

    public function validate (): void {
        if (check_ajax_referer('update_user_personal_data_nonce', 'nonce', false) == false) {
            $this->error('Доступ запрещен', 400);
        }
    }
}
?>