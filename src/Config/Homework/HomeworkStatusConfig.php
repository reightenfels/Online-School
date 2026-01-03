<?php
namespace app\src\Config\Homework;

class HomeworkStatusConfig {
    private array $statusIcons = array();

    public function __construct () {
        $this->statusIcons = [
            'Принято' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon2.svg',
            'На проверке' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon5.svg',
            'Отклонено' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon4.svg',
        ];
    }

    public function getIconUrlByStatus (string $status): string {
        if (isset($this->statusIcons[$status])) {
            return $this->statusIcons[$status];
        }

        return '';
    }
}
?>