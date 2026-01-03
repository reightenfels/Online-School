<?php
namespace app\src\Repositories\UserCourses;

use \app\src\Repositories\UserCourses\Interfaces\IUserCoursesRepository;

class UserCoursesRepository implements IUserCoursesRepository {
    public function getCoursesAcfList (int $userId): array {
        $coursesAcf = \get_field('dostupnye_kursy', 'user_' . $userId);

        return $coursesAcf ? $coursesAcf : array();
    }

    public function getCourseById (int $userId, int $courseId): array {
        $coursesAcf = $this->getCoursesAcfList($userId);

        foreach ($coursesAcf as $course) {
            if ($course['kurs'] == $courseId) {
                return $course;
            }
        }

        return array();
    }

    public function getCurrentCoursesList (int $userId): array {
        $currentCourses = array();

        $coursesAcf = $this->getCoursesAcfList($userId);

        foreach ($coursesAcf as $course) {
            if (!$course['projden']) {
                $currentCourses[] = $course;
            }
        }

        return $currentCourses;
    }

    public function getArchiveCoursesList (int $userId): array {
        $archiveCourses = array();

        $coursesAcf = $this->getCoursesAcfList($userId);

        foreach ($coursesAcf as $course) {
            if ($course['projden']) {
                $archiveCourses[] = $course;
            }
        }

        return $archiveCourses;
    }

    public function appendCourse (int $userId, int $courseId, int $isPaid, int $isCompleted): bool {
        $acfList = $this->getCoursesAcfList($userId);

        $acfList[] = [
            'kurs' => $courseId,
            'oplachen' => $isPaid,
            'projden' => $isCompleted
        ];

        return update_field('dostupnye_kursy', $acfList, 'user_' . $userId);
    }

    public function removeCourse (int $userId, int $courseId): bool {
        $acfList = $this->getCoursesAcfList($userId);

        $newAcfList = array();

        foreach ($acfList as $key => $course) {
            if ($course['kurs'] != $courseId) {
                $newAcfList[] = $course;
            }
        }

        return update_field('dostupnye_kursy', $newAcfList, 'user_' . $userId);
    }

    public function makeCoursePaided (int $userId, int $courseId): bool {
        $acfList = $this->getCoursesAcfList($userId);

        $newAcfList = array();

        foreach ($acfList as $key => $course) {
            if ($course['kurs'] == $courseId) {
                $course['oplachen'] = 1;

                $newAcfList[] = $course;
            }
            else {
                $newAcfList[] = $course;
            }
        }

        return update_field('dostupnye_kursy', $newAcfList, 'user_' . $userId);
    }

    public function makeCourseCompleted (int $userId, int $courseId): bool {
        $acfList = $this->getCoursesAcfList($userId);

        $newAcfList = array();

        foreach ($acfList as $key => $course) {
            if ($course['kurs'] == $courseId) {
                $course['projden'] = 1;

                $newAcfList[] = $course;
            }
            else {
                $newAcfList[] = $course;
            }
        }

        return update_field('dostupnye_kursy', $newAcfList, 'user_' . $userId);
    }

    public function makeCourseUncompleted (int $userId, int $courseId): bool {
        $acfList = $this->getCoursesAcfList($userId);

        $newAcfList = array();

        foreach ($acfList as $key => $course) {
            if ($course['kurs'] == $courseId) {
                $course['projden'] = 0;

                $newAcfList[] = $course;
            }
            else {
                $newAcfList[] = $course;
            }
        }

        return update_field('dostupnye_kursy', $newAcfList, 'user_' . $userId);
    }
}
?>