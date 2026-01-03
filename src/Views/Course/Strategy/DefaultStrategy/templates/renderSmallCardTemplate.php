<div class="courses__block">
    <div class="courses__top">
    <div class="courses__tags">
        <?php if (isset($params['educationFormat']) && $params['educationFormat']): ?>
            <div class="courses__tag">Формат обучения: <?= $params['educationFormat'] ?></div>
        <?php endif; ?>

        <?php if (isset($params['dateStart']) && $params['dateStart']): ?>
            <div class="courses__tag">Старт: <?= get_formatted_date($params['dateStart']) ?></div>
        <?php endif; ?>
    </div>
    <div class="courses__info">
        <?php if (isset($params['title'])): ?>
            <p class="courses__name"><?= $params['title'] ?></p>
        <?php endif; ?>

        <?php if (isset($params['shortDesc'])): ?>
            <p class="courses__text"><?= $params['shortDesc'] ?></p>
        <?php endif; ?>
    </div>
    </div>
    <a href="<?= $params['permalink'] ?? '' ?>" class="standart-btn">Подробнее</a>
</div>