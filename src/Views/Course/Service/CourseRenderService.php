<?php
/**
 * Класс для реализации логики отображения разных данных о курсах в зависимости от их типа (или от чего то еще)
 */
namespace app\src\Views\Course\Service;

use \app\src\Models\Course\Base\AbstractCourse;
use \app\src\Views\Course\Strategy\DefaultStrategy\DefaultRenderStrategy;
use \app\src\Views\Course\Context\RenderContext;
use \app\src\Repositories\UserCourses\UserCoursesRepository;
use \app\src\Repositories\UserProgress\UserProgressRepository;
use \app\src\Services\User\Courses\UserCoursesService;
use \app\src\Services\Modules\UnlockTime\UnlockModuleService;
use \app\src\Services\User\UserDocument\UserDocumentService;
use \app\src\Repositories\UserDocuments\UserDocumentsRepository;
use \app\src\Repositories\AdminHomeworkNotification\AdminHomeworkNotificationRepository;

class CourseRenderService {
    /**
     * Передаем в контекст стратегию по умолчанию.
     * Если для каких то типов курсов требуется другое отображение - пишем логику проверки здесь и передаем нужную стратегию (созданную по аналогии с дефолтной)
     */

    /**
     * Генерация параметров для отображения маленькой карточки курса при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderSmallCardParams (int $courseId): array {
        $course = AbstractCourse::getInstance($courseId);
        $fields = $course->getAcfFields();

        $params = [
            'educationFormat' => $course->getEdcFormatString(),
            'dateStart' => $fields['data_starta'] ?? '',
            'title' => $course->getTitle(),
            'shortDesc' => $fields['opisanie_v_kartochke'] ?? '',
            'permalink' => $course->getPermalink()
        ];

        return $params;
    }

    /**
     * Генерация параметров для отображения карточки курса при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderCardParams (int $courseId): array {
        // Потенциально узкое место: при создании объекта из БД тянется большой объем данных, а используется только малая часть
        $course = AbstractCourse::getInstance($courseId);
        $fields = $course->getAcfFields();

        $params = [
            'educationFormat' => $course->getEdcFormatString(),
            'dateStart' => $fields['data_starta'] ?? '',
            'title' => $course->getTitle(),
            'shortDesc' => $fields['opisanie_v_kartochke'] ?? '',
            'imageUrl' => $course->getImageUrl(),
            'permalink' => $course->getPermalink()
        ];

        return $params;
    }

    /**
     * Генерация параметров для отображения карточки курса на странице типа курсов при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderCourseTypeCardParams (int $courseId): array {
        // Потенциально узкое место: при создании объекта из БД тянется большой объем данных, а используется только малая часть
        $course = AbstractCourse::getInstance($courseId);
        $fields = $course->getAcfFields();

        $params = [
            'educationFormat' => $course->getEdcFormatString(),
            'tags' => $course->getTagNames(),
            'during' => $fields['prodolzhitelnost'] ?? '',
            'educationType' => $course->getEdcTypeString(),
            'title' => $course->getTitle(),
            'shortDesc' => $fields['opisanie_v_kartochke'] ?? '',
            'permalink' => $course->getPermalink()
        ];

        return $params;
    }

    /**
     * Генерация параметров для отображения страницы курса при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderCourseInfoPageParams (int $courseId): array {
        try {
            $course = AbstractCourse::getInstance($courseId);

            $params = [
                'courseObj' => $course
            ];

            return $params;
        }
        catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Генерация параметров отображения карточки курса в ЛК при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderCourseAccountParams (int $courseId, ?int $userId = NULL): array {
        $userId = $userId == NULL ? get_current_user_id() : $userId;

        $course = AbstractCourse::getInstance($courseId);
        $courseFields = $course->getAcfFields();

        $userCourseRepository = new UserCoursesRepository();

        $userCourseACF = $userCourseRepository->getCourseById($userId, $courseId);

        $params = [
            'dateStart' => $courseFields['data_starta'] ?? '',
            'isPaid' => $userCourseACF['oplachen'] ?? False,
            'educationFormat' => $course->getEdcFormatString(),
            'tags' => $course->getTagNames(),
            'during' => $courseFields['prodolzhitelnost'] ?? '',
            'educationType' => $course->getEdcTypeString(),
            'title' => $course->getTitle(),
            'shortDesc' => $courseFields['opisanie_v_kartochke'] ?? '',
            'materialsLink' => \get_permalink(655) . '?courseId=' . $courseId,
            'chatLink' => $courseFields['ssylka_na_chat_potoka'],
            'courseId' => $courseId,
            'userId' => $userId
        ];

        return $params;
    }

    /**
     * Генерация параметров отображения карточки курса в ЛК при дефолтной стратегии
     * 
     * @param int $courseId
     */
    private static function initDefaultRenderAdminCourseAccountParams (int $courseId, ?int $userId = NULL): array {
        $userId = $userId == NULL ? get_current_user_id() : $userId;

        $homeworkNotificationRepository = new AdminHomeworkNotificationRepository();
        $homeworksNotifications = $homeworkNotificationRepository->getAllNewUserHomeworks($userId);

        $notViewedHomeworksCount = 0;

        if (isset($homeworksNotifications) && is_array($homeworksNotifications)) {
            foreach ($homeworksNotifications as $notification) {
                if ($notification['course_id'] == $courseId) {
                    $notViewedHomeworksCount++;
                }
            }
        }

        $course = AbstractCourse::getInstance($courseId);
        $courseFields = $course->getAcfFields();

        $userCourseRepository = new UserCoursesRepository();

        $userCourseACF = $userCourseRepository->getCourseById($userId, $courseId);

        $params = [
            'dateStart' => $courseFields['data_starta'] ?? '',
            'isPaid' => $userCourseACF['oplachen'] ?? False,
            'educationFormat' => $course->getEdcFormatString(),
            'tags' => $course->getTagNames(),
            'during' => $courseFields['prodolzhitelnost'] ?? '',
            'educationType' => $course->getEdcTypeString(),
            'title' => $course->getTitle(),
            'shortDesc' => $courseFields['opisanie_v_kartochke'] ?? '',
            'materialsLink' => \get_permalink(655) . '?courseId=' . $courseId,
            'chatLink' => $courseFields['ssylka_na_chat_potoka'],
            'courseId' => $courseId,
            'notViewedHomeworksCount' => $notViewedHomeworksCount
        ];

        return $params;
    }

    public static function renderSmallCard (int $courseId): void {
        $params = self::initDefaultRenderSmallCardParams($courseId);

        $renderContext = new RenderContext(new DefaultRenderStrategy());
        $renderContext->renderSmallCard($params);
    }

    public static function renderCourseTypeCard (int $courseId): void {
        $params = self::initDefaultRenderCourseTypeCardParams($courseId);

        $renderContext = new RenderContext(new DefaultRenderStrategy());
        $renderContext->renderCourseTypeCard($params);
    }

    public static function renderCard (int $courseId): void {
        $params = self::initDefaultRenderCardParams($courseId);

        $renderContext = new RenderContext(new DefaultRenderStrategy());
        $renderContext->renderCard($params);
    }

    public static function renderInfoPage (int $courseId): void {
        try {
            $params = self::initDefaultRenderCourseInfoPageParams($courseId);

            $renderContext = new RenderContext(new DefaultRenderStrategy());
            $renderContext->renderInfoPage($params);
        }
        catch (\Exception $e) {
            error_log('Ошибка при рендере страницы курса: ' . $e->getMessage());
            echo '<div class="container">Не удалось загрузить курс. Обратитесь к разработчику для диагностики</div>';
        }
    }

    public static function renderAccountCard (int $courseId, ?int $userId = NULL): void {
        $params = self::initDefaultRenderCourseAccountParams($courseId, $userId);

        $renderContext = new RenderContext(new DefaultRenderStrategy());
        $renderContext->renderAccountCard($params);
    }

    public static function adminRenderAccountCard (int $courseId, ?int $userId = NULL): void {
        $params = self::initDefaultRenderAdminCourseAccountParams($courseId, $userId);

        $renderContext = new RenderContext(new DefaultRenderStrategy());
        $renderContext->adminRenderAccountCard($params);
    }

    public static function renderUserCourses (int $userId): void {
        $userDocumentsService = new UserDocumentService(
            new UserDocumentsRepository()
        );

        if ($userDocumentsService->documentsNotAccepted($userId)) {
            $params = [
                'url' => home_url()
            ];

            $renderContext = new RenderContext(new DefaultRenderStrategy());
            $renderContext->renderNoDocumentsCoursesPage($params);
        }

        else {
            $userCoursesRepository = new UserCoursesRepository();
            
            if (isset($_GET['type']) && $_GET['type'] == 'current') {
                $userCourses = $userCoursesRepository->getCurrentCoursesList($userId);
            }
            elseif (isset($_GET['type']) && $_GET['type'] == 'archive') {
                $userCourses = $userCoursesRepository->getArchiveCoursesList($userId);
            }
            else {
                $userCourses = $userCoursesRepository->getCurrentCoursesList($userId);
            }

            $userCoursesService = new UserCoursesService(
                new UserProgressRepository(),
                new UserCoursesRepository()
            );

            $userDocumentsTypesIds = $userDocumentsService->getAllDocumentsAcceptedTypesIds($userId);

            if (!empty($userCourses)) {
                foreach ($userCourses as $course) {
                    $courseObj = AbstractCourse::getInstance($course['kurs']);

                    $courseAcf = $courseObj->getAcfFields();
                    
                    $courseDocuments = $courseAcf['neobhodimye_dokumenty'];

                    if (!isset($courseDocuments) || !is_array($courseDocuments) || empty($courseDocuments) || !empty(array_intersect($userDocumentsTypesIds, $courseDocuments))) {
                        if ($course['oplachen']) {
                            $userCoursesService->createUserProgressIfNotExists($course['kurs'], $userId);
                        }

                        self::renderAccountCard($course['kurs'], $userId);
                    }
                }
            }

            else {
                echo 'Нет доступных курсов';
            }
        }
    }

    public static function adminRenderUserCourses (int $userId): void {
        $userDocumentsService = new UserDocumentService(
            new UserDocumentsRepository()
        );

        if ($userDocumentsService->documentsNotAccepted($userId)) {
            $params = [
                'url' => home_url()
            ];

            $renderContext = new RenderContext(new DefaultRenderStrategy());
            $renderContext->renderNoDocumentsCoursesPage($params);
        }

        else {
            $userCoursesRepository = new UserCoursesRepository();
            
            if (isset($_GET['type']) && $_GET['type'] == 'current') {
                $userCourses = $userCoursesRepository->getCurrentCoursesList($userId);
            }
            elseif (isset($_GET['type']) && $_GET['type'] == 'archive') {
                $userCourses = $userCoursesRepository->getArchiveCoursesList($userId);
            }
            else {
                $userCourses = $userCoursesRepository->getCurrentCoursesList($userId);
            }

            $userCoursesService = new UserCoursesService(
                new UserProgressRepository(),
                new UserCoursesRepository()
            );

            if (!empty($userCourses)) {
                foreach ($userCourses as $course) {
                    if ($course['oplachen']) {
                        $userCoursesService->createUserProgressIfNotExists($course['kurs'], $userId);
                    }

                    self::adminRenderAccountCard($course['kurs'], $userId);
                }
            }

            else {
                echo 'Нет доступных курсов';
            }
        }
    }
}
?>