<?php
/**
 * Класс определяет стратегию отображения курсов по умолчанию
 */
namespace app\src\Views\Course\Strategy\DefaultStrategy;

class DefaultRenderStrategy implements \app\src\Views\Course\Strategy\IRender\IRenderStrategy {
    public function renderSmallCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderSmallCardTemplate.php');
    }

    public function renderCourseTypeCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderCourseTypeCardTemplate.php');
    }

    public function renderCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderCardTemplate.php');
    }

    public function renderInfoPage (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderInfoPageTemplate.php');
    }

    public function renderAccountCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderAccountCardTemplate.php');
    }

    public function adminRenderAccountCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/admin/renderAccountCardTemplate.php');
    }

    public function renderNoDocumentsCoursesPage (array $params): void {
        include (get_template_directory_uri(  ) . '/app/src/Views/Course/Strategy/DefaultStrategy/templates/renderNoDocumentsCoursesTemplate.php');
    }
}
?>