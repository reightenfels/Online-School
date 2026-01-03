<?php
/**
 * Реализует вывод данных о курсе с помощью выбранной стратегии
 */
namespace app\src\Views\Course\Context;

use \app\src\Views\Course\Strategy\IRender\IRenderStrategy;

class RenderContext {
    function __construct (private IRenderStrategy $renderStrategy) { }

    public function renderCard (array $params): void {
        $this->renderStrategy->renderCard($params);
    } 

    public function renderCourseTypeCard (array $params): void {
        $this->renderStrategy->renderCourseTypeCard($params);
    }

    public function renderSmallCard (array $params): void {
        $this->renderStrategy->renderSmallCard($params);
    }

    public function renderInfoPage (array $params): void {
        $this->renderStrategy->renderInfoPage($params);
    }

    public function renderAccountCard (array $params): void {
        $this->renderStrategy->renderAccountCard($params);
    }

    public function adminRenderAccountCard (array $params): void {
        $this->renderStrategy->adminRenderAccountCard($params);
    }

    public function renderNoDocumentsCoursesPage (array $params): void {
        $this->renderStrategy->renderNoDocumentsCoursesPage($params);
    }
}
?>