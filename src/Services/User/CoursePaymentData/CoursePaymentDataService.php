<?php
namespace app\src\Services\User\CoursePaymentData;

use \app\src\Repositories\CoursePaymentData\Interfaces\ICoursePaymentDataRepository;
use \app\src\Models\CoursePaymentData\CoursePaymentDataModel;

class CoursePaymentDataService {
    public function __construct (
        private ICoursePaymentDataRepository $coursePaymentDataRepository
    ) {}

    public function create (array $params): int {
        $modelBuilder = CoursePaymentDataModel::builder();
        
        if (isset($params['ID'])) {
            $modelBuilder->setId($params['ID']);
        }

        if (isset($params['orderId'])) {
            $modelBuilder->setOrderId($params['orderId']);
        }

        if (isset($params['userId'])) {
            $modelBuilder->setUserId($params['userId']);
        }

        if (isset($params['courseId'])) {
            $modelBuilder->setCourseId($params['courseId']);
        }

        $model = $modelBuilder->build();

        return $this->coursePaymentDataRepository->create($model);
    }
}
?>