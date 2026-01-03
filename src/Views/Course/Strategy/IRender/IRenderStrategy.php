<?php
/**
 * Интерфейс определяющий набор функционала для дочерних 
 * стратегий отображения разных шаблонов разных курсов
 */
namespace app\src\Views\Course\Strategy\IRender;

interface IRenderStrategy {
    /**
     * Функция для отображения маленькой версии карточки курса
     * 
     * @param array $params
     */
    public function renderSmallCard (array $params): void;

    /**
     * Функция для отображения карточки курса на странице типа курсов
     */
    public function renderCourseTypeCard (array $params): void;

    /**
     * Функция отображения шаблона карточки курса (НЕ ЛК)
     * 
     * @param array $params
     */
    public function renderCard (array $params): void;

    /**
     * Функция отображения шаблона страницы с описательным содержимым курса
     * 
     * @param array $params
     */
    public function renderInfoPage (array $params): void;

    /**
     * Функция отображения шаблона карточки курса в ЛК
     * 
     * @param array $params
     */
    public function renderAccountCard (array $params): void;

    /**
     * Функция отображения шаблона карточки курса на странице управления прогресса пользователем
     * 
     * @param array $params
     */
    public function adminRenderAccountCard (array $params): void;

    /**
     * Функция отображения шаблона страницы курсов в ЛК если не загружены документы
     * 
     * @param array $params
     */

    public function renderNoDocumentsCoursesPage (array $params): void;
}
?>