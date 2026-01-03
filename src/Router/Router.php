<?php
namespace app\src\Router;

use \app\src\Controllers\PaymentController;
use \app\src\Controllers\UploadHomeworkController;
use \app\src\Controllers\DeleteHomeworkController;
use \app\src\Controllers\UploadDocumentsController;
use \app\src\Controllers\UpdateUserPersonalDataController;
use \app\src\Controllers\RegistrationController;
use \app\src\Controllers\LoginController;
use \app\src\Controllers\AdminChangeHomeworkStatusController;
use \app\src\Controllers\AdminOpenUserModuleController;
use \app\src\Controllers\UpdateHomeworkCommentController;
use \app\src\Services\Payment\Gateways\PaymentProcessRobokassa;
use \app\src\Repositories\UserPersonalData\UserPersonalDataRepository;
use \app\src\Services\User\Homeworks\UserHomeworksService;
use \app\src\Repositories\Homework\HomeworkRepository;
use \app\src\Repositories\UserProgress\UserProgressRepository;
use \app\src\Services\User\UserPersonalData\UserPersonalDataService;
use \app\src\Services\User\Modules\UnlockTime\UnlockModuleService;
use \app\src\Repositories\AdminHomeworkNotification\AdminHomeworkNotificationRepository;
use \app\src\Services\User\Courses\UserCoursesService;
use \app\src\Repositories\UserCourses\UserCoursesRepository;

class Router {
    public static function registerRobokassaPaymentEndpoint (): void {
        add_action('wp_ajax_course_payment_robokassa', [new PaymentController(new PaymentProcessRobokassa()), 'index']);
    }

    public static function registerHomeworkUploadEndpoint (): void {
        add_action('wp_ajax_homework_upload', [new UploadHomeworkController(
            new UserHomeworksService(
                new HomeworkRepository()
            ),
            new UserProgressRepository(),
            new AdminHomeworkNotificationRepository()
        ), 'index']);
    }

    public static function registerHomeworkDeleteEndpoint (): void {
        add_action('wp_ajax_homework_delete', [new DeleteHomeworkController(
            new UserHomeworksService(
                new HomeworkRepository()
            ),
            new UserProgressRepository(),
            new AdminHomeworkNotificationRepository()
        ), 'index']);
    }

    public static function registerRobokassaSuccessPaymentEndpoint (): void {
        add_action('rest_api_init', function () {
            register_rest_route( 'crazy/v1', '/robokassa-success-payment-handle', array(
                'methods'             => 'GET',
                'callback'            => [new PaymentProcessRobokassa, 'PaymentSuccessHandler'],
                'permission_callback' => '__return_true',
            ) );
        });
    }

    public static function registerRobokassaFailPaymentEndpoint (): void {
        add_action('rest_api_init', function () {
            register_rest_route( 'crazy/v1', '/robokassa-fail-payment-handle', array(
                'methods'             => 'POST',
                'callback'            => [new PaymentProcessRobokassa, 'PaymentFailHandler'],
                'permission_callback' => '__return_true',
            ) );
        });
    }

    public static function registerUploadUserDocumentEndpoint (): void {
        add_action('wp_ajax_user_document_upload', [new UploadDocumentsController, 'index']);
    }

    public static function registerUpdateUserPersonalDataEndpoint (): void {
        add_action('wp_ajax_update_user_personalData', [new UpdateUserPersonalDataController(
            new UserPersonalDataService(
                new UserPersonalDataRepository()
            )
        ), 'index']);
    }

    public static function registerRegistrationEndpoint (): void {
        add_action('wp_ajax_nopriv_user_registration', [new RegistrationController, 'index']);
    }

    public static function registerLoginEndpoint (): void {
        add_action('wp_ajax_nopriv_user_login', [new LoginController, 'index']);
    }

    public static function registerAdminChangeHomeworkEndpoint (): void {
        add_action('wp_ajax_admin_update_homework_status', [new AdminChangeHomeworkStatusController(
            new UserHomeworksService (
                new HomeworkRepository()
            ),
            new UserProgressRepository(),
            new UserCoursesService(
                new UserProgressRepository(),
                new UserCoursesRepository()
            )
        ), 'index']);
    }

    public static function registerAdminOpenUserModuleEndpoint (): void {
        add_action('wp_ajax_admin_open_user_module', [new AdminOpenUserModuleController(
            new UnlockModuleService(
                new UserProgressRepository()
            )
        ), 'index']);
    }

    public static function registerAdminUpdateHomeworkCommentEndpoint (): void {
        add_action('wp_ajax_admin_update_homework_comment', [new UpdateHomeworkCommentController(
            new UserHomeworksService(
                new HomeworkRepository()
            )
        ), 'index']);
    }

    public static function registerAllEndpoints (): void {
        self::registerRobokassaPaymentEndpoint();
        self::registerHomeworkUploadEndpoint();
        self::registerHomeworkDeleteEndpoint();
        self::registerRobokassaSuccessPaymentEndpoint();
        self::registerRobokassaFailPaymentEndpoint();
        self::registerUploadUserDocumentEndpoint();
        self::registerUpdateUserPersonalDataEndpoint();
        self::registerRegistrationEndpoint();
        self::registerLoginEndpoint();
        self::registerAdminChangeHomeworkEndpoint();
        self::registerAdminOpenUserModuleEndpoint();
        self::registerAdminUpdateHomeworkCommentEndpoint();
    }
}
?>