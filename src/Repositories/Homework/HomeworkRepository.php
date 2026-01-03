<?php
namespace app\src\Repositories\Homework;

use \app\src\Repositories\Homework\Interfaces\IHomeworkRepository;
use \app\src\Models\Homework\HomeworkModel;

class HomeworkRepository implements IHomeworkRepository {
    public function getHomeworkByStudentProgressId (int $studentProgressId): ?array {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}homework WHERE student_progress_id = %d", $studentProgressId);

        $rows = $wpdb->get_results($sql, ARRAY_A);

        if (!$rows) {
            return NULL;
        }

        $homeworkModels = array();

        foreach ($rows as $row) {
            $homeworkModel = HomeworkModel::builder()
                            ->setId($row['id'])
                            ->setFileId($row['file_id'])
                            ->setStudentProgressId($row['student_progress_id'])
                            ->setStatus($row['status'])
                            ->setTeacherComment($row['teacher_comment'])
                            ->setCreatedAt($row['created_at'])
                            ->build();

            $homeworkModels[] = $homeworkModel;
        }

        return $homeworkModels;
    }

    public function getHomeworkById (int $homeworkId): ?HomeworkModel {
        global $wpdb;

        $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}homework WHERE id = %d", $homeworkId);

        $row = $wpdb->get_row($sql, ARRAY_A);

        if (!$row) {
            return NULL;
        }

        $homeworkModel = HomeworkModel::builder()
                        ->setId($row['id'])
                        ->setFileId($row['file_id'])
                        ->setStudentProgressId($row['student_progress_id'])
                        ->setStatus($row['status'])
                        ->setTeacherComment($row['teacher_comment'])
                        ->setCreatedAt($row['created_at'])
                        ->build();

        return $homeworkModel;
    }

    public function insert (HomeworkModel $homeworkModel): int {
        global $wpdb;

        $wpdb->insert("{$wpdb->prefix}homework", [
            'file_id' => $homeworkModel->getFileId(),
            'student_progress_id' => $homeworkModel->getStudentProgressId(),
            'status' => $homeworkModel->getStatus(),
            'teacher_comment' => $homeworkModel->getTeacherComment(),
            'created_at' => $homeworkModel->getCreatedAt()
        ]);

        $insertId = $wpdb->insert_id;

        if ($insertId == 0) {
            error_log('Не удалось добавить строку в таблицу homework');
        }

        return $insertId;
    }

    public function delete (int $homeworkId): void {
        global $wpdb;

        $wpdb->delete("{$wpdb->prefix}homework", ['id' => $homeworkId]);
    }

    public function updateStatus (int $homeworkId, string $status): void {
        global $wpdb;

        $wpdb->update("{$wpdb->prefix}homework", [
            'status' => $status
        ], ['id' => $homeworkId]);
    }

    public function updateComment (int $homeworkId, string $comment): void {
        global $wpdb;

        $wpdb->update("{$wpdb->prefix}homework", [
            'teacher_comment' => $comment
        ], ['id' => $homeworkId]);
    }
}
?>