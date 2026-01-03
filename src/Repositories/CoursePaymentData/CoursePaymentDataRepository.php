<?php
namespace app\src\Repositories\CoursePaymentData;

use \app\src\Repositories\CoursePaymentData\Interfaces\ICoursePaymentDataRepository;
use \app\src\Models\CoursePaymentData\CoursePaymentDataModel;

class CoursePaymentDataRepository implements ICoursePaymentDataRepository {
    public function create (CoursePaymentDataModel $coursePaymentDataModel): int {
        global $wpdb;

        $wpdb->insert("{$wpdb->prefix}course_payment_data", [
            'payment_order_id' => $coursePaymentDataModel->getOrderId(),
            'user_id' => $coursePaymentDataModel->getUserId(),
            'course_id' => $coursePaymentDataModel->getCourseId()
        ]);

        return $wpdb->insert_id;
    }

    public function getByOrderId (string $orderId): ?CoursePaymentDataModel {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}course_payment_data WHERE payment_order_id = %s", $orderId);

        $row = $wpdb->get_row($sql, ARRAY_A);

        if (!isset($row) || empty($row)) {
            return NULL;
        }

        $coursePaymentDataModel = CoursePaymentDataModel::builder()
                                    ->setId($row['id'])
                                    ->setOrderId($row['payment_order_id'])
                                    ->setUserId($row['user_id'])
                                    ->setCourseId($row['course_id'])
                                    ->build();

        return $coursePaymentDataModel;
    }

    public function deleteByOrderId (string $orderId): void {
        global $wpdb;

        $wpdb->delete("{$wpdb->prefix}course_payment_data", [
            'payment_order_id' => $orderId
        ]);
    }
}
?>