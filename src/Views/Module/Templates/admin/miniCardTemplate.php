<div class="my-learning__block">
    <div class="my-learning__status">

        <?php if (isset($params['iconUrl']) && $params['iconUrl']): ?>
            <img src="<?= $params['iconUrl'] ?>" alt="" class="learning__icon">
        <?php endif; ?>

        <?php if(isset($params['status']) && $params['status']): ?>
            <p><?= $params['status'] ?></p>
        <?php endif; ?>
    </div>
    <div class="my-learning__content">

        <?php if (isset($params['title']) && $params['title']): ?>
            <p class="learning__name"><?= $params['title'] ?></p>
        <?php endif; ?>

        <?php if (isset($params['notViewedHomeworksCount']) && $params['notViewedHomeworksCount'] != 0): ?>
            <span style="color: red; font-size: 19px;">+ <?= $params['notViewedHomeworksCount'] ?> непросмотренных ДЗ</span>
        <?php endif; ?>

        <div class="learning__modul-wr" style="flex-wrap: wrap">

            <?php if (isset($params['countNumber']) && $params['countNumber']): ?>
                <span class="learning__modul"><?= $params['countNumber'] ?> Модуль</span>
            <?php endif; ?>

            <?php if (in_array($params['status'], [
                'Задание проверено',
                'Задание отклонено',
                'На проверке',
                'Открыт'
            ])): ?>
                <form action="" method="GET">
                    <input type="hidden" name="courseId" value="<?= $params['courseId'] ?? '' ?>">
                    <input type="hidden" name="moduleId" value="<?= $params['moduleId'] ?? ''  ?>">
                    <input type="hidden" name="userId" value="<?= $params['userId'] ?? ''  ?>">
                    <button class="learning__plus">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 5V19M5 12H19" stroke="#31383A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>                                    
                    </button>
                </form>

            <?php else: ?>
                <button 
                    class="admin-open-module-to-student"
                    data-course-id="<?= $params['courseId'] ?? ''  ?>"
                    data-user-id="<?= $params['userId'] ?? ''  ?>"
                    data-module-id="<?= $params['moduleId'] ?? ''  ?>"
                    >
                    Открыть модуль для студента
                </button>

            <?php endif; ?>
        </div>
    </div>
</div>