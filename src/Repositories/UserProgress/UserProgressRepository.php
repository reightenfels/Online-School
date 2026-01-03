<?php
namespace app\src\Repositories\UserProgress;

use \app\src\Repositories\UserProgress\Interfaces\IUserProgressRepository;
use \app\src\Models\UserProgress\UserProgressModel;

class UserProgressRepository implements IUserProgressRepository {
    public function getProgressDataByModuleId (int $userId, int $moduleId, int $courseId): ?UserProgressModel {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}student_progress WHERE user_id = %d AND module_id = %d AND course_id = %d", $userId, $moduleId, $courseId);

        $row = $wpdb->get_row($sql, ARRAY_A);

        if (!$row) {
            return NULL;
        }

        $model = UserProgressModel::builder()
                    ->setId($row['id'])
                    ->setUserId($row['user_id'])
                    ->setCourseId($row['course_id'])
                    ->setModuleId($row['module_id'])
                    ->setModuleStatus($row['module_status'])
                    ->setDateOfHomeworkAccept($row['date_of_homework_accept'])
                    ->setDateOfStart($row['date_of_start'])
                    ->build();

        return $model;
    }

    public function insert (UserProgressModel $userProgressModel): int {
        global $wpdb;

        $wpdb->insert("{$wpdb->prefix}student_progress", [
            'user_id' => $userProgressModel->getUserId(),
            'course_id' => $userProgressModel->getCourseId(),
            'module_id' => $userProgressModel->getModuleId(),
            'module_status' => $userProgressModel->getModuleStatus(),
            'date_of_homework_accept' => $userProgressModel->getDateOfHomeworkAccept(),
            'date_of_start' => $userProgressModel->getDateOfStart(),
        ]);

        $insertId = $wpdb->insert_id;

        if ($insertId == 0) {
            error_log('Не удалось добавить строку в таблицу student_progress');
        }

        return $insertId;
    }

    public function updateStatus (int $userProgressId, string $status): void {
        global $wpdb;

        $wpdb->update("{$wpdb->prefix}student_progress", [
            'module_status' => $status
        ], ['id' => $userProgressId]);
    }

    public function getById (int $userProgressId): ?UserProgressModel {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}student_progress WHERE id = %d", $userProgressId);

        $row = $wpdb->get_row($sql, ARRAY_A);

        if (!$row) {
            return NULL;
        }

        $model = UserProgressModel::builder()
                    ->setId($row['id'])
                    ->setUserId($row['user_id'])
                    ->setCourseId($row['course_id'])
                    ->setModuleId($row['module_id'])
                    ->setModuleStatus($row['module_status'])
                    ->setDateOfHomeworkAccept($row['date_of_homework_accept'])
                    ->setDateOfStart($row['date_of_start'])
                    ->build();

        return $model;
    }

    public function updateDateOfHomeworkAccepted (int $userProgressId, ?string $date): void {
        global $wpdb;

        $wpdb->update("{$wpdb->prefix}student_progress", [
            'date_of_homework_accept' => $date
        ], ['id' => $userProgressId]);
    }

    public function getAllProgressByCourseId (int $userId, int $courseId): ?array {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}student_progress WHERE user_id = %d AND course_id = %d", $userId, $courseId);

        $rows = $wpdb->get_results($sql, ARRAY_A);

        if (!isset($rows) && empty($rows)) {
            return NULL;
        }

        $progressArr = array();

        foreach ($rows as $row) {
            $model = UserProgressModel::builder()
                    ->setId($row['id'])
                    ->setUserId($row['user_id'])
                    ->setCourseId($row['course_id'])
                    ->setModuleId($row['module_id'])
                    ->setModuleStatus($row['module_status'])
                    ->setDateOfHomeworkAccept($row['date_of_homework_accept'])
                    ->setDateOfStart($row['date_of_start'])
                    ->build();

            $progressArr[] = $model;
        }

        return $progressArr;
    }
}

?>