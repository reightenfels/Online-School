<?php
namespace app\src\Services\Payment\Gateways;

use \app\src\Services\Payment\Interfaces\IPaymentProcess;
use \app\src\Models\Course\Base\AbstractCourse;
use \app\src\Repositories\UserProgress\UserProgressRepository;
use \app\src\Repositories\UserCourses\UserCoursesRepository;
use \app\src\Services\User\Courses\UserCoursesService;
use \app\src\Repositories\CoursePaymentData\CoursePaymentDataRepository;
use \app\src\Services\User\CoursePaymentData\CoursePaymentDataService;

class PaymentProcessRobokassa implements IPaymentProcess {
    public function initPaymentProcess (array $params): array {
        $orderId = random_int(1000000000, 9999999999);

        $params['orderId'] = $orderId;

        $preparedParams = $this->getPreparedParams($params);

        $paymentUrl = $this->getPaymentUrl($preparedParams);

        $coursePaymentDataService = new CoursePaymentDataService(
            new CoursePaymentDataRepository()
        );

        $coursePaymentDataService->create([
            'orderId' => $orderId,
            'userId' => $params['userId'],
            'courseId' => $params['courseId']
        ]);

        $paymentResult = [
            'paymentUrl' => $paymentUrl
        ];

        return $paymentResult;
    }

    public function getPreparedParams (array $params): array {
        if (!isset($params['courseId']) || empty($params['courseId'])) {
            throw new \InvalidArgumentException('Не указан параметр courseId при создании платежной ссылки Robokassa');
        }

        if (!isset($params['userId']) || empty($params['userId'])) {
            throw new \InvalidArgumentException('Не указан параметр userId при создании платежной ссылки Robokassa');
        }

        if (!isset($params['orderId']) || empty($params['orderId'])) {
            throw new \InvalidArgumentException('Не указан параметр orderId при создании платежной ссылки Robokassa');
        }

        $courseId = $params['courseId'];
        $userId = $params['userId'];
        $orderId = $params['orderId'];

        $course = AbstractCourse::getInstance($courseId);
        $fields = $course->getAcfFields();
        $price = (float)$fields['czena'];

        $invoicesItems[] = [
            'Name' => "Курс \"" . $course->getTitle() . "\"",
            'Quantity' => 1,
            'Cost' => $price,
            'Tax' => 'vat0',
            'PaymentMethod' => 'full_payment',
            'PaymentObject' => 'commodity',
        ];

        $desc = 'Оплата курса';
    
        $params = [
            'InvId' => $orderId,
            'OutSum' => $price,
            'Description' => $desc,
            // 'IsTest' => 1,
            'InvoiceType' => 'Reusable',
            'Culture' => 'ru',
            'InvoiceItems' => $invoicesItems,
            'UserFields' => [
                'shp_courseId' => $courseId,
                'shp_userId' => '' . $userId . '',
            ],
            'SuccessUrl2Data' => [
                'Url' => get_rest_url(0, '/crazy/v1/robokassa-success-payment-handle'),
                'Method' => 'GET',
            ],
            'FailUrl2Data' => [
                'Url' => get_rest_url(0, '/crazy/v1/robokassa-fail-payment-handle'),
                'Method' => 'POST',
            ],
        ];

        return $params;
    }

    public function getPaymentUrl (array $params): string | null {
        try {
            $robokassa = new \Robokassa\Robokassa(
                [
                    'login'     => $_ENV['ROBOKASSA_LOGIN'] ?: '',
                    'password1' => $_ENV['ROBOKASSA_PASSWORD1'] ?: '',
                    'password2' => $_ENV['ROBOKASSA_PASSWORD2'] ?: '',
                    'hashType'  => 'md5',
                ],
                new \Robokassa\Client\HttpClient()
            );

            $url = $robokassa->payment()->sendJwt($params);

            return $url;

        } catch (Exception $e) {
            error_log('Ошибка при создании платежной ссылки Robokassa: ' . $e->getMessage());
        }
    }

    public function PaymentSuccessHandler ($request): void {
        // обработчик статуса оплаты 
        $params = $request->get_params();

        ob_start();
        var_dump($params);
        $res = ob_get_clean();

        error_log('ROBO PARAMS: ' . $res);

        $orderId;

        $coursePaymentDataRepository = new CoursePaymentDataRepository();

        $coursePaymentDataModel = $coursePaymentDataRepository->getByOrderId($orderId);

        if ($coursePaymentDataModel == NULL) {
            error_log('Не найдены данные для ID = ' . $orderId);
        }

        $userId = $coursePaymentDataModel->getUserId();

        if ($userId == NULL) {
            error_log('Не найден userId для ID = ' . $orderId);
        }

        $courseId = $coursePaymentDataModel->getCourseId();

        if ($courseId == NULL) {
            error_log('Не найден courseId для ID = ' . $orderId);
        }

        $coursePaymentDataRepository->deleteByOrderId($orderId);

        $userCoursesService = new UserCoursesService(
            new UserProgressRepository(),
            new UserCoursesRepository()
        );

        $course = AbstractCourse::getInstance($courseId);
        $courseFields = $course->getAcfFields($courseId);

        // Если куплен составной курс - он удаляется из ACF курсов пользователя, и туда добавляются составные
        if ($courseFields['vklyuchaet_drugie_kursy']) {
            $emeddedCoursesIds = $courseFields['vklyuchennye_kursy'];

            if (isset($emeddedCoursesIds) && !empty($emeddedCoursesIds)) {
                $userCoursesService->removeCourse($userId, $courseId);

                foreach ($emeddedCoursesIds as $embCourseId) {
                    $userCoursesService->appendCourse($userId, $embCourseId, 1, 0);
                }
            }
        }
        else {
            $this->userCoursesService->makeCoursePaided($userId, $courseId);
        }
    }

    public function PaymentFailHandler ($request): void {
        // обработчик статуса оплаты 
        $params = $request->get_params();

        ob_start();
        var_dump($params);
        $res = ob_get_clean();

        error_log('ROBO PARAMS: ' . $res);


        /* SUCCESS: */
        /*
        $courseID;
        */
        // UserCoursesService::addCourse($courseId);
        // UserCourseModulesService::initUserCourseModules($courseId);        
    }
}
?>