<?php
namespace app\src\Config\UserDocument;

class UserDocumentConfig {
    public array $config = array();

    public function __construct () {
        $this->config = [ 
            'waiting_check' => [
                'title' => 'Ожидает проверки',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon5.svg',
            ],

            'accepted' => [
                'title' => 'Принято',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon2.svg',
            ],

            'rejected' => [
                'title' => 'Отклонено',
                'iconUrl' => get_template_directory_uri(  ) . '/app/src/Views/Module/Assets/Img/learning-icon4.svg',
            ],
        ];
    }
}
?>