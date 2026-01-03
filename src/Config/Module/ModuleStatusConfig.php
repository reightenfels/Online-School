<?php
namespace app\src\Config\Module;

class ModuleStatusConfig {
    public array $statusModulesData;

    public function __construct () {
        $this->statusModulesData = [
            'homework_accepted' => [
                'title' => 'Задание проверено',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon2.svg'
            ],

            'homework_rejected' => [
                'title' => 'Задание отклонено',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon4.svg'
            ],

            'on_checking' => [
                'title' => 'На проверке',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon5.svg'
            ],

            'opened' => [
                'title' => 'Открыт',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon1.svg'
            ],
            
            'locked' => [
                'title' => 'Закрыт',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon3.svg'
            ]
        ];
    }
}
?>