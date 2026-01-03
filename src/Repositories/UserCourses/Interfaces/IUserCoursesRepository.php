<?php
namespace app\src\Repositories\UserCourses\Interfaces;

interface IUserCoursesRepository {
    public function getCoursesAcfList (int $userId): array;
    public function getCourseById (int $userId, int $courseId): array;
    public function getCurrentCoursesList (int $userId): array;
    public function getArchiveCoursesList (int $userId): array;
    public function appendCourse (int $userId, int $courseId, int $isPaid, int $isCompleted): bool;
    public function removeCourse (int $userId, int $courseId): bool;
    public function makeCoursePaided (int $userId, int $courseId): bool;
    public function makeCourseCompleted (int $userId, int $courseId): bool;
    public function makeCourseUncompleted (int $userId, int $courseId): bool;
}
?>