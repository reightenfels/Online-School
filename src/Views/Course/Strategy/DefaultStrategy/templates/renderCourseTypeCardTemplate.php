<div class="retraining__block">
    <div class="retraining__wr">
        <div class="retraining__block-tabs">
            <?php if (isset($params['educationFormat']) && $params['educationFormat']): ?>
                <div class="retraining__block-tab">Обучение: <?= $params['educationFormat'] ?></div>
            <?php endif; ?>

            <?php if (isset($params['tags']) && $params['tags']): ?>
                <?php if (!is_array($params['tags'])): ?>

                    <div class="retraining__block-tab"><?= $params['tags'] ?></div>

                <?php else: ?>

                    <?php foreach ($params['tags'] as $tag): ?>

                        <div class="retraining__block-tab"><?= $tag ?></div>

                    <?php endforeach; ?>

                <?php endif; ?>
            <?php endif; ?>

            <?php if (isset($params['during']) && $params['during']): ?>
                <div class="retraining__block-tab">Курс: <?= $params['during'] ?></div>
            <?php endif; ?>

            <?php if (isset($params['educationType']) && $params['educationType']): ?>
                <div class="retraining__block-tab">Формат: <?= $params['educationType'] ?></div>
            <?php endif; ?>
        </div>

        <?php if (isset($params['title']) && $params['title']): ?>
            <p class="retraining__name"><?= $params['title'] ?></p>
        <?php endif; ?>

        <?php if (isset($params['shortDesc']) && $params['shortDesc']): ?>
            <p class="retraining__text">
                <?= $params['shortDesc'] ?>
            </p>
        <?php endif; ?>
    </div>
    <a href="<?= $params['permalink'] ?? '' ?>" class="standart-btn">Подробнее</a>
</div>