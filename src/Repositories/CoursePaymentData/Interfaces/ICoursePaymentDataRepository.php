<?php
namespace app\src\Repositories\CoursePaymentData\Interfaces;

use \app\src\Models\CoursePaymentData\CoursePaymentDataModel;

interface ICoursePaymentDataRepository {
    public function create (CoursePaymentDataModel $coursePaymentDataModel): int;
    public function getByOrderId (string $orderId): ?CoursePaymentDataModel;
    public function deleteByOrderId (string $orderId): void;
}
?>