<?php
namespace app\src\Controllers;

use \app\src\Services\Payment\Interfaces\IPaymentProcess;

class PaymentController extends MainController {
    function __construct (
        private IPaymentProcess $paymentStrategy
    ) { }

    public function index (): void {
        $this->validate();

        $courseId = sanitize_text_field($_POST['courseId']);
        $userId = sanitize_text_field($_POST['userId']);

        $params = [
            'courseId' => $courseId,
            'userId' => $userId
        ];

        try {
            $paymentProcessResult = $this->paymentStrategy->initPaymentProcess($params);

            \wp_send_json_success( $paymentProcessResult, 200 );
        }
        
        catch (\Exception $e) {
            error_log('Ошибка при создании платежной ссылки: ' . $e->getMessage());

            $responseData = [ 
                'message' => 'Не удалось создать ссылку на оплату. Попробуйте позже'
            ];

            \wp_send_json_error( $responseData, 400 );
        }
    }

    public function validate (): void {
        if (check_ajax_referer( 'payment_course_nonce', 'nonce', false ) == false) {
            $this->error('Доступ запрещен', 400);
        }

        $this->checkParam('courseId');

        $this->checkParam('userId');
    }
}
?>