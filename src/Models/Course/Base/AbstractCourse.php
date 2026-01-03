<?php
/**
 * Абстрактный класс для всех типов курсов
 */
namespace app\src\Models\Course\Base;

use \app\src\Models\Module\Module;
use \app\src\Models\ModuleFile\ModuleFile;

class AbstractCourse {
    private int $ID;
    private string $title;
    private array|bool $fields;
    private ?object $typeTerm = null;
    private ?object $educationTypeTerm = null;
    private ?object $educationFormatTerm = null;
    private ?array $tagsTerms = array();

    function __construct (int $ID) {
        $this->ID = $ID;

        $this->title = \get_post($ID)->post_title;

        // Инициализация ACF полей
        $this->fields = \get_fields($ID);

        // Инициализация типа курса
        $courseTypeTerms = \get_the_terms($ID, 'course_type');
        if (!empty($courseTypeTerms) && isset($courseTypeTerms[0])) {
            $this->typeTerm = $courseTypeTerms[0];
        }

        // Инициализация типа обучения
        $educationTypeTerms = \get_the_terms($ID, 'course_education_type');
        if (!empty($educationTypeTerms) && isset($educationTypeTerms[0])) {
            $this->educationTypeTerm = $educationTypeTerms[0];
        }

        // Инициализация формата обучения
        $educationFormatTerms = \get_the_terms($ID, 'course_education_format');
        if (!empty($educationFormatTerms) && isset($educationFormatTerms[0])) {
            $this->educationFormatTerm = $educationFormatTerms[0];
        }

        // Инициализация тегов
        $tagsTerms = \get_the_terms($ID, 'course_tag');
        if (!empty($tagsTerms)) {
            $this->tagsTerms = $tagsTerms;
        }
    }

    /**
     * Возвращает объект курса
     */
    public static function getInstance (int $ID): AbstractCourse {
        $courseTypeTerms = \get_the_terms($ID, 'course_type');

        $typeID = -1;

        if (!empty($courseTypeTerms) && isset($courseTypeTerms[0])) {
            $typeID = $courseTypeTerms[0]->term_id;
        }

        switch ($typeID) {
            case 11:
                return new \app\src\Models\Course\Supervision($ID);
                break;

            case 10:
                return new \app\src\Models\Course\Webinar($ID);
                break;

            case 9:
                return new \app\src\Models\Course\Seminar($ID);
                break;

            case 8:
                return new \app\src\Models\Course\AdvancedTraining($ID);
                break;

            case 7:
                return new \app\src\Models\Course\ProfessionalRetraining($ID);
                break;

            default:
                //throw new \Exception('Не удалось инициализировать объект курса');
                return new AbstractCourse($ID);
                break;
        }
    }

    /**
     * Возвращает ID
     */
    public function getId (): int {
        return $this->ID ?? -1;
    }

    /**
     * Возвращает название
     */
    public function getTitle (): string {
        return $this->title ?? '';
    }

    /**
     * Возвращает ACF поля
     */
    public function getAcfFields (): array | false {
        return $this->fields;
    }

    /**
     * Возвращает тип курса
     */
    public function getTypeId (): int | false {
        return $this->typeTerm != null ? $this->typeTerm->term_id : false;
    }

    /**
     * Возвращает ID типа образования
     */
    public function getEdcTypeId (): int | false {
        return $this->educationTypeTerm != null ? $this->educationTypeTerm->term_id : false;
    }

    /**
     * Возвращает название типа образования
     */
    public function getEdcTypeString (): string | false {
        return $this->educationTypeTerm != null ? $this->educationTypeTerm->name : false;
    }

    /**
     * Возвращает ID формата образования
     */
    public function getEdcFormatId (): int | false {
        return $this->educationFormatTerm != null ? $this->educationFormatTerm->term_id : false;
    }

    /**
     * Возвращает название формата образования
     */
    public function getEdcFormatString (): string | false {
        return $this->educationFormatTerm != null ? $this->educationFormatTerm->name : false;
    }

    /**
     * Возвращает ID изображения
     */
    public function getImageId (): string | false {
        return \get_post_thumbnail_id($this->ID);
    }

    /**
     * Возвращает url изображения
     */
    public function getImageUrl (): string | false {
        $imageId = $this->getImageId();

        return \wp_get_attachment_image_url($imageId, 'full');
    }

    /**
     * Возвращает постоянную ссылку
     */
    public function getPermalink (): string | false {
        return \get_permalink($this->ID);
    }

    /**
     * Возвращает названия тегов
     */
    public function getTagNames (): array {
        $names = array();

        $names = array_map(function ($elem) {
            return $elem->name;
        }, $this->tagsTerms);

        return $names;
    }

    /**
     * Возвращает все модули курса
     */
    public function getModules (): array {
        $modules = array();

        if (isset($this->fields['moduli']) && !empty($this->fields['moduli']) && $this->fields['moduli'][0]['modul']) {
            foreach ($this->fields['moduli'] as $elem) {
                // Вынести создание модели в репозиторий

                $module = $elem['modul'];
                $fields = \get_fields($module->ID);
                $videoData = $fields['video'];

                $moduleFilesObjArr = array();

                $moduleFilesACF = $fields['materialy_dlya_obucheniya'];
                
                if (isset($moduleFilesACF) && $moduleFilesACF) {
                    foreach ($moduleFilesACF as $file) {
                        $moduleFileObj = ModuleFile::builder()
                                        ->setFileId($file['fajl'])
                                        ->setFileTitle($file['nazvanie'])
                                        ->build();

                        $moduleFilesObjArr[] = $moduleFileObj;
                    }
                }
                
                $moduleObj = Module::builder()
                            ->setId($module->ID)
                            ->setTitle($module->post_title)
                            ->setDesc($module->post_content)
                            ->setUnlockType($elem['tip_otkrytiya'])
                            ->setDaysToOpen((int)$elem['kolichestvo_n_dnej_dlya_otkrytiya'])
                            ->setVideoData($videoData)
                            ->setFiles($moduleFilesObjArr)
                            ->build();

                $modules[] = $moduleObj;
            }
        }

        return $modules;
    }

    /**
     * Возвращает ID первого модуля курса
     */
    public function getFirstModuleId (): ?int {
        $modules = $this->getModules();

        if ($modules) {
            return $modules[0]->getID();
        }
        else {
            return NULL;
        }
    }

    /**
     * Возвращает ID последнего модуля курса
     */
    public function getLastModuleId (): ?int {
        $modules = $this->getModules();

        if ($modules) {
            return $modules[count($modules) - 1]->getID();
        }
        else {
            return NULL;
        }
    }

    /**
     * Возвращает ID предыдущего модуля
     * 
     * @param int $moduleId
     */
    public function getPrevModuleId(int $moduleId): int {
        $modules = $this->getModules();

        foreach ($modules as $key => $module) {
            if ($module->getID() == $moduleId) {
                if ($key == 0) {
                    return $moduleId;
                }
                else {
                    return $modules[$key - 1]->getID();
                }
            }
        }

        return -1;
    }

    /**
     * Возвращает порядковый номер модуля по ID
     * 
     * @param int $moduleId
     */
    public function getModuleCountNumber (int $moduleId): int {
        $modules = $this->getModules();

        foreach ($modules as $key => $module) {
            if ($module->getID() == $moduleId) {
                return $key + 1;
            }
        }

        return -1;
    }

    /**
     * Возвращает данные модуля по ID
     * 
     * @param int $moduleId
     */
    public function getModuleById (int $moduleId): ?Module {
        $modules = $this->getModules();

        foreach ($modules as $key => $module) {
            if ($module->getID() == $moduleId) {
                return $module;
            }
        }

        return NULL;
    }
}
?>