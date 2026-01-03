<?php
namespace app\src\Views\Module\Service;

use \app\src\Models\Homework\HomeworkModel;
use \app\src\Repositories\Homework\Interfaces\IHomeworkRepository;

class HomeworkRenderService {
    public function __construct (
        private IHomeworkRepository $homeworkRepository
    ) {}

    public function renderHomeworksCardsList (int $userProgressId): void {
        $homeworksArr = $this->homeworkRepository->getHomeworkByStudentProgressId($userProgressId);

        if (isset($homeworksArr) && !empty($homeworksArr)) {
            foreach ($homeworksArr as $key => $homework) {
                include (get_template_directory(  ) . '/app/src/Views/Module/Templates/moduleHomeworkCardTemplate.php');
            }
        }
    }

    public function adminRenderHomeworksCardsList (int $userProgressId): void {
        $homeworksArr = $this->homeworkRepository->getHomeworkByStudentProgressId($userProgressId);

        if (isset($homeworksArr) && !empty($homeworksArr)) {
            foreach ($homeworksArr as $key => $homework) {
                include (get_template_directory(  ) . '/app/src/Views/Module/Templates/admin/moduleHomeworkCardTemplate.php');
            }
        }
    }
}
?>