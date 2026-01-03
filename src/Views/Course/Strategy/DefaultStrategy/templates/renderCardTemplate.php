<a href="<?= $params['permalink'] ?? '' ?>" class="program__block">
    <div class="program__wr">
        <div class="program__wr-bg"></div>
        <div class="program__wr-content">
            <div class="program__tags">
                <?php if (isset($params['educationFormat']) && $params['educationFormat']): ?>
                    <div class="program__tag">Формат обучения: <?= $params['educationFormat'] ?? '' ?></div>
                <?php endif; ?>
                    
                <?php if (isset($params['dateStart']) && $params['dateStart']): ?>
                    <div class="program__tag">Старт: <?= $params['dateStart'] ? get_formatted_date($params['dateStart']) : '' ?></div>
                <?php endif; ?>
            </div>

            <?php if (isset($params['title'])): ?>
                <p class="program__name"><?= $params['title'] ?></p>
            <?php endif; ?>

            <?php if (isset($params['shortDesc'])): ?>
                <div class="program__text"><?= $params['shortDesc'] ?></div>
            <?php endif; ?>
        </div>

        <?php if (isset($params['imageUrl'])): ?>
            <img src="<?= $params['imageUrl'] ?>" alt="" class="program__img">
        <?php endif; ?>
    </div>
    <div href="<?= $params['permalink'] ?? '' ?>" class="program__link standart-btn">Подробнее</div>
</a>