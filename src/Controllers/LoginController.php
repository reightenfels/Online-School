<?php
namespace app\src\Controllers;

class LoginController extends MainController {
    public function index (): void {
        $this->validate();

        $login = sanitize_text_field($_POST['login']);
        $password = sanitize_text_field($_POST['password']);

        $loginData = [
            'user_login' => $login,
            'user_password' => $password
        ];

        $user = wp_signon($loginData);

        if (is_wp_error($user)) {
            $this->error('Авторизация не удалась: ' . $user->get_error_message(), 400);
        }
        else {
            wp_send_json_success([
                'message' => 'Авторизация прошла успешно',
                'redirectUrl' => get_permalink(655)
            ], 200);
        }
    }

    public function validate (): void {
        if (check_ajax_referer('login_nonce', 'nonce', false) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('login');

        $this->checkParam('password');
    }
}
?>