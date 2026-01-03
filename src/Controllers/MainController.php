<?php
namespace app\src\Controllers;

abstract class MainController {
    public abstract function index (): void;

    public function error (string $message, int $code): void {
        wp_send_json_error([
            'message' => $message
        ], $code);
    }

    public function issetParam (string $param): bool {
        return (isset($_POST[$param]) && !empty($_POST[$param])) || (isset($_GET[$param]) && !empty($_GET[$param])) || (isset($_FILES[$param]) && !empty($_FILES[$param]));
    }

    public function paramError (string $param): void {
        wp_send_json_error([
            'message' => 'Параметр ' . $param . ' не может быть пустым'
        ], 400);
    }

    public function checkParam (string $param): void {
        if (!$this->issetParam($param)) {
            $this->paramError($param);
        }
    }
}   
?>