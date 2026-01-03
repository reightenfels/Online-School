<?php
namespace app\src\Controllers;

class RegistrationController extends MainController {
    public function index (): void {
        $this->validate();

        $filesIds = $this->uploadFiles();
        
        $fileUrls = array_map(function ($id) {
            return get_attached_file($id);
        }, $filesIds);

        $sendMailResult = $this->sendMail($fileUrls);

        $this->deleteFiles($filesIds);

        if ($sendMailResult) {
            wp_send_json_success([
                'message' => 'Форма успешно отправлено'
            ], 200);
        }

        else {
            error_log('Не удалось отправить форму на почту');
            $this->error('Не удалось отправить форму', 400);
        }
    }

    public function uploadFiles (): array {
        if (!isset($_FILES['documents']) || empty($_FILES['documents'])) {
            return array();
        }

        $fileIds = array();

        foreach ($_FILES['documents']['name'] as $fileKey => $fileValue) {
            $name = $_FILES['documents']['name'][$fileKey];
            $fullPath = $_FILES['documents']['full_path'][$fileKey];
            $type = $_FILES['documents']['type'][$fileKey];
            $tmpName = $_FILES['documents']['tmp_name'][$fileKey];
            $error = $_FILES['documents']['error'][$fileKey];

            if ($error != UPLOAD_ERR_OK) {
                continue;
            }

            $sideloadArr = [
                'name' => $name,
                'full_path' => $fullPath,
                'type' => $type,
                'tmp_name' => $tmpName,
                'error' => $error
            ];

            $fileId = media_handle_sideload($sideloadArr);

            $fileIds[] = $fileId;
        }

        return $fileIds;
    }

    public function sendMail (array $filesUrls): bool {
        $fio = sanitize_text_field( $_POST['fio'] );
        $phone = sanitize_text_field( $_POST['phone'] );
        $email = sanitize_text_field( $_POST['email'] );

        $to = get_option('admin_email');
        $subject = 'Запрос на регистрацию';

        $message = 'ФИО: ' . $fio . '<br>';
        $message .= 'Телефон: ' . $phone . '<br>';
        $message .= 'Email: ' . $email . '<br>';

        $headers = array(
            'content-type: text/html',
        );

        return wp_mail( $to, $subject, $message, $headers, $filesUrls );
    }

    public function deleteFiles ($filesIds): void {
        foreach ($filesIds as $id) {
            wp_delete_attachment($id);
        }
    }

    public function validate (): void {
        if (check_ajax_referer('registration_nonce', 'nonce', false) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('fio');

        $this->checkParam('phone');

        $this->checkParam('email');

        $this->checkParam('documents');
    }
}
?>