<?php
namespace app\src\Repositories\AdminHomeworkNotification;

use \app\src\Repositories\AdminHomeworkNotification\Interfaces\IAdminHomeworkNotificationRepository;
use \app\src\Models\HomeworkNotification\HomeworkNotificationModel;

class AdminHomeworkNotificationRepository implements IAdminHomeworkNotificationRepository {
    public function insert (int $homeworkId): void {
        global $wpdb;

        $wpdb->insert("{$wpdb->prefix}admin_new_homework_notification", [
            'homework_id' => $homeworkId
        ]);
    }

    public function getAllNewUserHomeworks (int $userId): ?array {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT course_id, module_id, homework_id FROM wp_admin_new_homework_notification as anhn JOIN wp_homework as h ON anhn.homework_id = h.id JOIN wp_student_progress AS sp ON h.student_progress_id = sp.id WHERE sp.user_id = %d", $userId);
    
        $rows = $wpdb->get_results($sql, ARRAY_A);

        if (!isset($rows) || empty($rows)) {
            return NULL;
        }

        return $rows;
    }

    public function delete (int $homeworkId): void {
        global $wpdb;

        $wpdb->delete("{$wpdb->prefix}admin_new_homework_notification", [
            'homework_id' => $homeworkId
        ]);
    }
}
?>