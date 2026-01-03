<?php
namespace app\src\Repositories\AdminHomeworkNotification\Interfaces;

interface IAdminHomeworkNotificationRepository {
    public function insert (int $homeworkId): void;
    public function getAllNewUserHomeworks (int $userId): ?array;
    public function delete (int $homeworkId): void;
}
?>