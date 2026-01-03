<?php
$course = $params['courseObj'];
$fields = $course->getAcfFields();
?>

<?php if (isset($fields['banner'])): ?>
    <?php $block = $fields['banner']; ?>

    <section class="learning">
        <div class="container">
            <div class="learning__wr">
                <div class="learning__content">
                    <div class="learning__tags">
                        <?php if ($course->getEdcFormatString()): ?>
                            <div class="learning__tag">Обучение: <?= $course->getEdcFormatString() ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($fields['prodolzhitelnost'])): ?>
                            <div class="learning__tag">Курс: <?= $fields['prodolzhitelnost'] ?></div>
                        <?php endif; ?>

                        <?php if (isset($fields['dlitelnost_v_godah'])): ?>
                            <div class="learning__tag">Длительность обучения: <?= $fields['dlitelnost_v_godah'] ?></div>
                        <?php endif; ?>

                        <?php if (isset($fields['data_starta'])): ?>
                            <div class="learning__tag" style="background: #AED9D0; border-color: #AED9D0;">Старт нового потока: <?= \get_formatted_date_with_year($fields['data_starta']) ?></div>
                        <?php endif; ?>
                    </div>
                    <h1 class="learning__title"><?= get_the_title() ?></h1>

                    <?php if (isset($block['tekst'])): ?>
                        <div class="learning__text">
                            <?= $block['tekst'] ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($block['opisanie_dokumenta_po_okonchaniyu'])): ?>
                        <div class="learning__info md-show">
                            <p class="learning__people-name">Документ по окончанию:</p>
                            <div class="learning__people-text"><?= $block['opisanie_dokumenta_po_okonchaniyu'] ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="learning__btns">
                        <button class="learning__btn-training" data-fancybox data-src="#request-modal">Оставить заявку на обучение</button>
                        <button class="learning__btn-why" data-fancybox data-src="#question-modal">Задать вопрос</button>
                    </div>
                </div>
                <div class="learning__info-wr">

                    <?php if (isset($block['opisanie_dokumenta_po_okonchaniyu'])): ?>
                        <div class="learning__info">
                            <p class="learning__people-name">Документ по окончанию:</p>
                            <div class="learning__people-text"><?= $block['opisanie_dokumenta_po_okonchaniyu'] ?></div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (get_post_thumbnail_id( get_the_ID() )): ?>
                    <img src="<?= wp_get_attachment_image_url(get_post_thumbnail_id( get_the_ID() ), 'full') ?>" alt="learning__img-people" class="learning__img-people">
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['opisanie'])): ?>
    <?php $block = $fields['opisanie']; ?>

    <section class="course-description">
        <div class="container">
            <?php if (isset($block['izobrazhenie_sleva'])): ?>
                <img src="<?= $block['izobrazhenie_sleva']['url'] ?>" alt="<?= $block['izobrazhenie_sleva']['alt'] ?>" class="course-description__big">
            <?php endif; ?>

            <div class="course-description__content">
                <?php if (isset($block['zagolovok'])): ?>
                    <?= $block['zagolovok'] ?>
                <?php endif; ?>

                <?php if (isset($block['tekst'])): ?>
                    <div class="course-description__text">
                        <?= $block['tekst'] ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($block['izobrazheniya_sprava'])): ?>
                    <div class="course-description__imgs">
                        <?php $list = $block['izobrazheniya_sprava']; ?>

                        <?php if (isset($list) && !empty($list)): ?>

                            <?php foreach ($list as $img): ?>
                                <img src="<?= $img['url'] ?>" alt="<?= $img['alt'] ?>" class="course-description__img">
                            <?php endforeach; ?>

                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['komu_podojdet'])): ?>
    <?php $block = $fields['komu_podojdet']; ?>

    <section class="course">
        <div class="container">
            <?php if (isset($block['zagolovok'])): ?>
                <?= $block['zagolovok'] ?>
            <?php endif; ?>

            <?php if (isset($block['kartochki'])): ?>
                <div class="course__blocks">
                    <?php $list = $block['kartochki']; ?>

                    <?php if (isset($list) && !empty($list)): ?>

                        <?php foreach ($list as $key => $elem): ?>
                            <div class="course__block">
                                <div class="course__head">

                                    <?php if (isset($elem['ikonka'])): ?>
                                        <div class="course__icon">
                                            <img src="<?= $elem['ikonka']['url'] ?>" alt="<?= $elem['ikonka']['alt'] ?>" class="course__img">
                                        </div>
                                    <?php endif; ?>

                                    <?php $num = $key + 1 <= 9 ? '0' . $key + 1 : $key + 1; ?>
                                    <span class="course__num"><?= $num ?>.</span>
                                </div>
                                <div class="course__info">
                                    <?php if (isset($elem['zagolovok'])): ?>
                                        <div class="course__name"><?= $elem['zagolovok'] ?></div>
                                    <?php endif; ?>

                                    <?php if (isset($elem['tekst'])): ?>
                                        <div class="course__text"><?= $elem['tekst'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['chto_dast_obuchenie'])): ?>
    <?php $block = $fields['chto_dast_obuchenie']; ?>

    <section class="study">
        <div class="container">

            <?php if (isset($block['zagolovok'])): ?>
                <?= $block['zagolovok'] ?>
            <?php endif; ?>

            <?php if (isset($block['kartochki'])): ?>
                <div class="study__blocks-wr">
                    <div class="study__blocks">
                        <div class="study__line-wr">
                            <div class="study__line"></div>
                            <div class="study__line-active"></div>
                        </div>
                        <div class="study__blocks-content">
                            <?php $list = $block['kartochki']; ?>

                            <?php if (isset($list) && !empty($list)): ?>

                                <?php foreach ($list as $elem): ?>
                                    <div class="study__block-wr ">
                                        <div class="study__kr">
                                            <div class="study__kr-center"></div>
                                            <div class="study__block">
                                                <?php if (isset($elem['zagolovok'])): ?>
                                                    <div class="study__name"><?= $elem['zagolovok'] ?></div>
                                                <?php endif; ?>

                                                <?php if (isset($elem['tekst'])): ?>
                                                    <div class="study__text">
                                                        <?= $elem['tekst'] ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                    </div>
                                <?php endforeach; ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['posle_okonchaniya']) && isset($fields['posle_okonchaniya']['zagolovok'])): ?>
    <?php $block = $fields['posle_okonchaniya']; ?>

    <section class="students">
        <div class="container">
            <?php if (isset($block['kartochki_sleva'])): ?>
                <div class="students__blocks">
                    <?php $list = $block['kartochki_sleva']; ?>

                    <?php if (isset($list) && !empty($list)): ?>

                        <?php foreach ($list as $elem): ?>
                            <div class="students__block">

                                <?php if (isset($elem['ikonka'])): ?>
                                    <div class="students__icon">
                                        <img src="<?= $elem['ikonka']['url'] ?>" alt="<?= $elem['ikonka']['alt'] ?>" class="students__img">
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($elem['tekst'])): ?>
                                    <div class="students__text"><?= $elem['tekst'] ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                                
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="students__banner">
                <?php if (isset($block['zagolovok'])): ?>
                    <p class="students__banner-name"><?= $block['zagolovok'] ?></p>
                <?php endif; ?>

                <?php if (isset($block['izobrazhenie'])): ?>
                    <img src="<?= $block['izobrazhenie']['url'] ?>" alt="<?= $block['izobrazhenie']['alt'] ?>" class="students__img-people">
                <?php endif; ?>
            </div>

            <?php if (isset($block['kartochki_sprava'])): ?>
                <div class="students__blocks">
                    <?php $list = $block['kartochki_sprava']; ?>

                    <?php if (isset($list) && !empty($list)): ?>

                        <?php foreach ($list as $elem): ?>
                            <div class="students__block">

                                <?php if (isset($elem['ikonka'])): ?>
                                    <div class="students__icon">
                                        <img src="<?= $elem['ikonka']['url'] ?>" alt="<?= $elem['ikonka']['alt'] ?>" class="students__img">
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($elem['tekst'])): ?>
                                    <div class="students__text"><?= $elem['tekst'] ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['programma_kursa']) && $course->getModules()): ?>
    <?php 
    $block = $fields['programma_kursa'];
    $modules = $course->getModules(); 
    ?>

    <section class="course-program">
        <div class="course-program-bg">
            <div class="container">

                <?php if ($block['zagolovok']): ?>
                    <?= $block['zagolovok'] ?>
                <?php endif; ?>

                <div class="course-program__blocks">
                    <?php foreach ($modules as $key => $module): ?>
                        <?php $isHide = ($key + 1) > 6 ? 'display: none' : ''; ?>

                        <div class="single-teacher__block course-program__block" style="<?= $isHide ?>">
                            <div class="single-teacher__block-top">
                                <div class="course-program__name">
                                    <span><?= $key + 1 ?> Модуль</span>

                                    <?php if ($module->getTitle()): ?>
                                        <p><?= $module->getTitle() ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="single-teacher-arrow">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 1V15M1 8H15" stroke="#31383A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                            <div class="single-teacher__block-content" style="display: none;">
                                <div class="single-teacher__block-wr">
                                    <?php if ($module->getDesc()): ?>
                                        <?= $module->getDesc() ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="course-program__btn standart-btn">Показать все модули</div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['kak_prohodit_obuchenie'])): ?>
    <?php $block = $fields['kak_prohodit_obuchenie']; ?>

    <section class="practical-psychology">
        <div class="container">

            <?php if ($block['izobrazhenie']): ?>
                <img src="<?= $block['izobrazhenie']['url'] ?>" alt="<?= $block['izobrazhenie']['alt'] ?>" class="practical-psychology__img">
            <?php endif; ?>

            <div class="practical-psychology__content">

                <?php if ($block['zagolovok']): ?>
                    <?= $block['zagolovok'] ?>
                <?php endif; ?>

                <?php if ($block['tekst']): ?>
                    <div class="practical-psychology__list">
                        <?= $block['tekst'] ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['dokument'])): ?>
    <?php $block = $fields['dokument']; ?>

    <section class="document">
        <div class="container">
            <div class="document__head">
                <?php if ($block['zagolovok']): ?>
                    <?= $block['zagolovok'] ?>
                <?php endif; ?>

                <?php if ($block['podzagolovok']): ?>
                    <div class="document__text"><?= $block['podzagolovok'] ?></div>
                <?php endif; ?>
            </div>
            <div class="document__wr">
                <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/doc-kr.svg" alt="document__kr" class="document__kr">

                <?php if ($block['izobrazhenie']): ?>
                    <div class="document__img">
                        <img src="<?= $block['izobrazhenie']['url'] ?>" alt="<?= $block['izobrazhenie']['alt'] ?>" class=" wow fadeInUp" data-wow-delay="0.5s">
                    </div>
                <?php endif; ?>

                <?php if ($block['opisanie']): ?>
                    <div class="document__info wow fadeIn" data-wow-delay="0.7s">
                        <?= $block['opisanie'] ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (isset($fields['prepodavatel']) && $fields['prepodavatel'] && $fields['prepodavateli']): ?>
    <?php $block = $fields['prepodavateli']; ?>

    <section class="teachers">
        <div class="container">
            <div class="teachers__wr slider__wr">
                <div class="teachers__content">
                    <div class="teachers__content-top">
                        <?php if ($block['zagolovok']): ?>
                            <?= $block['zagolovok'] ?>
                        <?php endif; ?>

                        <?php if ($block['tekst']): ?>
                            <div class="teachers__text">
                                <?= $block['tekst'] ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($block['ssylka_dlya_perehoda']): ?>
                            <a href="<?= $block['ssylka_dlya_perehoda'] ?>" class="program__btn">
                                <div class="program__btn-name">Все преподаватели</div>
                                <div class="program__btn-arrow">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                </div>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="slider__nav teachers__nav">
                        <div class="slider__nav-prev">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4" d="M16.6667 10H3.33334M3.33334 10L8.33334 5M3.33334 10L8.33334 15"
                                    stroke="#58575C" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="slider__nav-from">1</div>
                        <div class="slider__nav-progress">
                            <div class="slider__nav-line"></div>
                        </div>

                        <div class="slider__nav-to"><?= count($fields['prepodavatel']) ?></div>
                        <div class="slider__nav-next">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4" d="M3.33337 10H16.6667M16.6667 10L11.6667 5M16.6667 10L11.6667 15"
                                    stroke="#58575C" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                    </div>

                </div>
                <?php $list = $fields['prepodavatel']; ?>

                <?php if (isset($list) && !empty($list)): ?>

                    <div class="teachers__blocks owl-carousel">
                        
                        <?php foreach ($list as $teacherId): ?>
                            <?php
                            $post = get_post($teacherId);

                            $title = $post->post_title;
                            $imageUrl = wp_get_attachment_image_url(get_post_thumbnail_id($teacherId), 'full');
                            $content = $post->post_content;
                            $permalink = get_permalink($teacherId);
                            ?>
                            <div class="teacher__block">
                                <div class="teacher__block-content">
                                    <div class="teacher__img">
                                        <img src="<?= $imageUrl ?>" alt="">
                                    </div>
                                    <p class="teacher__name"><?= $title ?></p>
                                    <div class="teacher__text">
                                        <?= $content ?>
                                    </div>
                                </div>
                                <a href="<?= $permalink ?>" class="standart-btn">Подробнее...</a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$reviewsQuery = new WP_Query([
    'post_type' => 'review',
    'meta_query' => [
        [
            'key' => 'projdennyj_kurs',
            'value' => get_the_ID(),
            'compare' => '='
        ]
    ]
]);
?>

<?php if ($reviewsQuery->have_posts() && $fields['otzyvy']): ?>
    <?php $block = $fields['otzyvy']; ?>

    <section class="reviews">
        <div class="reviews-wr slider__wr">
            <div class="container">

                <div class="reviews__head">
                    <div class="reviews__head-left">
                        <?php if ($block['zagolovok']): ?>
                            <?= $block['zagolovok'] ?>
                        <?php endif; ?>

                        <?php if ($block['podzagolovok']): ?>
                            <div class="reviews__text"><?= $block['podzagolovok'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="slider__nav reviews__nav">
                        <div class="slider__nav-prev">
                            <svg width="16" height="12" viewBox="0 0 16 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.32" d="M14.6666 6H1.33329M1.33329 6L6.33329 1M1.33329 6L6.33329 11"
                                    stroke="#58575C" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="slider__nav-from">1</div>
                        <div class="slider__nav-progress">
                            <div class="slider__nav-line"></div>
                        </div>

                        <div class="slider__nav-to"><?= count($reviewsQuery->posts) ?></div>
                        <div class="slider__nav-next">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4" d="M3.33337 10H16.6667M16.6667 10L11.6667 5M16.6667 10L11.6667 15"
                                    stroke="#58575C" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                    </div>
                </div>
                <div class="reviews__blocks owl-carousel">
                    <?php while ($reviewsQuery->have_posts()): $reviewsQuery->the_post() ?>
                        <?php
                        $reviewId = get_the_ID();

                        $post = get_post($reviewId);
                        $reviewFields = get_fields($reviewId);

                        $title = $post->post_title;
                        $videoUrl = $reviewFields['ssylka_na_video'];
                        $previewImgData = $reviewFields['prevyu_video'];
                        $reivewAvatar = wp_get_attachment_image_url(get_post_thumbnail_id($reviewId), 'full');
                        ?>

                        <div class="reviews__block">
                            <a href="<?= $videoUrl ?>" class="reviews__video" data-fancybox>
                                <img src="<?= $previewImgData['url'] ?>" alt="<?= $previewImgData['alt'] ?>" class="reviews-img">
                                <div class="reviews__video-shadow"></div>
                                <div class="reviews__play">
                                    <img src="<?= get_template_directory_uri() ?>/static/imgs/icons/reviews-play1.png" alt="" class="reviews__play-icon1">
                                    <img src="<?= get_template_directory_uri() ?>/static/imgs/icons/reviews-play2.png" alt="" class="reviews__play-icon2">
                                    <img src="<?= get_template_directory_uri() ?>/static/imgs/icons/reviews-play3.png" alt="" class="reviews__play-icon3">
                                </div>
                            </a>
                            <div class="reviews__name-wr">
                                <img src="<?= $reivewAvatar ?>" alt="" class="reviews__img-people">
                                <p class="reviews__name"><?= $title ?></p>
                            </div>

                        </div>
                    <?php endwhile; ?>

                    <?php wp_reset_postdata(  ); ?>
                </div>

                <?php if ($block['ssylka_dlya_perehoda']): ?>
                    <a href="<?= $block['ssylka_dlya_perehoda'] ?>" class="program__btn">
                        <div class="program__btn-name">Смотреть все отзывы</div>
                        <div class="program__btn-arrow">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php $block = $fields['ostavit_zayavku']; ?>
<section class="plans">
    <div class="container">
        <div class="plans__banner">
            <div class="plans__banner-content">

                <?php if ($block['zagolovok']): ?>
                    <?= $block['zagolovok'] ?>
                <?php endif; ?>

                <?php if ($block['tekst']): ?>
                    <div class="plans__banner-list">
                        <?= $block['tekst'] ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($block['izobrazhenie']): ?>
                <img src="<?= $block['izobrazhenie']['url'] ?>" alt="<?= $block['izobrazhenie']['alt'] ?>" class="plans__banner-img">
            <?php endif; ?>

            <div class="plans__banner-card">
                <span class="plans__banner-pw">
                    Полный курс обучения
                </span>
                <p class="plans__banner-name"><?= $course->getTitle() ?></p>
                <p class="plans__banner-price"><?= formatThousandRubles((float)$fields['czena'] / 1000.0) ?></p>

                <?php
                $megaCourseTitle = $course->getTitle();

                if (isset($fields['vklyuchaet_drugie_kursy']) && isset($fields['vklyuchennye_kursy']) && !empty($fields['vklyuchennye_kursy'])) {
                    $emdCoursesTitles = array();

                    foreach ($fields['vklyuchennye_kursy'] as $embCourseId) {
                        $embCourse = \app\src\Models\Course\Base\AbstractCourse::getInstance($embCourseId);
                        $embCourseTitle = $embCourse->getTitle();

                        $emdCoursesTitles[] = $embCourseTitle;
                    }

                    if (!empty($emdCoursesTitles)) {
                        $megaCourseTitle .= ' (' . implode(' + ', $emdCoursesTitles) . ')';
                    }
                }
                ?>

                <?php if (is_user_logged_in()): ?>
                    <button class="plans__btn" data-fancybox data-src="#request-course-modal" data-title="<?= $megaCourseTitle ?>">Оставить заявку на обучение</button>

                <?php else: ?>
                    <a href="<?= get_permalink(727) ?>" class="plans__btn">Оставить заявку на обучение</a>

                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($fields['vklyuchaet_drugie_kursy']) && isset($fields['vklyuchennye_kursy']) && !empty($fields['vklyuchennye_kursy'])): ?>
            <div class="plans__cards">

                <?php
                $embeddedCourses = $fields['vklyuchennye_kursy'];
                ?>

                <?php foreach ($embeddedCourses as $embCourseId): ?>
                    <?php
                    $embCourse = \app\src\Models\Course\Base\AbstractCourse::getInstance($embCourseId);
                    $embCourseModules = $embCourse->getModules();
                    $embCourseFields = get_fields($embCourseId);
                    ?>

                    <div class="plans__card">
                        <span class="plans__card-mod">Первый модуль</span>
                        <p class="plans__card-name"><?= $embCourse->getTitle() ?></p>
                        <div class="plans__card-tags">
                            <div class="plans__card-tag">Курс: <?= $embCourseFields['prodolzhitelnost'] ?></div>

                            <?php if (count($embCourseModules) > 0): ?>
                                <div class="plans__card-tag">Модули 1 - <?= count($embCourseModules) ?></div>

                            <?php else: ?>
                                <div class="plans__card-tag">Модули 0</div>

                            <?php endif; ?>
                        </div>
                        <p class="plans__price"><?= formatThousandRubles((float)$embCourseFields['czena'] / 1000.0) ?></p>

                        <?php if (is_user_logged_in()): ?>
                            <button class="plans__btn" data-fancybox data-src="#request-course-modal" data-title="<?= $embCourse->getTitle() ?>">Оставить заявку на обучение</button>

                        <?php else: ?>
                            <a href="<?= get_permalink(727) ?>" class="plans__btn">Оставить заявку на обучение</a>

                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        

        
    </div>
</section>