<div class="my-courses-wr__block">
    <div class="my-courses__wr-date">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path opacity="0.72" d="M3 8V12.8696C3.00114 13.9647 3.41808 15.0146 4.15934 15.7889C4.90059 16.5633 5.90563 16.9988 6.95392 17H13.0461C14.0944 16.9988 15.0994 16.5633 15.8407 15.7889C16.5819 15.0146 16.9989 13.9647 17 12.8696V8H3ZM10 14.1875H6.76923C6.62642 14.1875 6.48946 14.1282 6.38848 14.0227C6.2875 13.9173 6.23077 13.7742 6.23077 13.625C6.23077 13.4758 6.2875 13.3327 6.38848 13.2273C6.48946 13.1218 6.62642 13.0625 6.76923 13.0625H10C10.1428 13.0625 10.2798 13.1218 10.3808 13.2273C10.4817 13.3327 10.5385 13.4758 10.5385 13.625C10.5385 13.7742 10.4817 13.9173 10.3808 14.0227C10.2798 14.1282 10.1428 14.1875 10 14.1875ZM13.2308 11.375H6.76923C6.62642 11.375 6.48946 11.3157 6.38848 11.2102C6.2875 11.1048 6.23077 10.9617 6.23077 10.8125C6.23077 10.6633 6.2875 10.5202 6.38848 10.4148C6.48946 10.3093 6.62642 10.25 6.76923 10.25H13.2308C13.3736 10.25 13.5105 10.3093 13.6115 10.4148C13.7125 10.5202 13.7692 10.6633 13.7692 10.8125C13.7692 10.9617 13.7125 11.1048 13.6115 11.2102C13.5105 11.3157 13.3736 11.375 13.2308 11.375Z" fill="#58575C"/>
            <path opacity="0.72" d="M13.2632 4.0075V3.5C13.2632 3.36739 13.2059 3.24021 13.1039 3.14645C13.0019 3.05268 12.8635 3 12.7193 3C12.5751 3 12.4367 3.05268 12.3347 3.14645C12.2327 3.24021 12.1754 3.36739 12.1754 3.5V4H7.82457V3.5C7.82457 3.36739 7.76727 3.24021 7.66527 3.14645C7.56328 3.05268 7.42495 3 7.28071 3C7.13647 3 6.99814 3.05268 6.89614 3.14645C6.79415 3.24021 6.73685 3.36739 6.73685 3.5V4.0075C5.83862 4.04709 4.98115 4.36401 4.30306 4.90703C3.62496 5.45005 3.16588 6.18744 3 7H17C16.8341 6.18744 16.375 5.45005 15.6969 4.90703C15.0189 4.36401 14.1614 4.04709 13.2632 4.0075Z" fill="#58575C"/>
        </svg>

        <?php if (isset($params['dateStart']) && $params['dateStart']): ?>
            <p>Старт обучения: <span><?= $params['dateStart'] ?></span></p>           
        <?php endif; ?>
    </div>
    <div class="my-courses-wr__content">
        <?php if (isset($params['isPaid']) && $params['isPaid']): ?>
            <div class="my-courses-status active">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="9" cy="9" r="9" fill="#00C44E"/>
                    <path d="M13 6L7.5 11.5L5 9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p>Оплачен</p>
            </div>

        <?php else: ?>
            <div class="my-courses-status">
                <p>Не оплачен</p>
            </div>

        <?php endif; ?>
        <div class="my-courses__top">
            <div class="my-courses-wr__tegs">
                <?php if (isset($params['educationFormat']) && $params['educationFormat']): ?>
                    <p class="my-courses-wr__teg">Обучение: <?= $params['educationFormat'] ?></p>
                <?php endif; ?>

                <?php if (isset($params['tags']) && $params['tags']): ?>
                    <?php if (!is_array($params['tags'])): ?>

                        <div class="my-courses-wr__teg"><?= $params['tags'] ?></div>

                    <?php else: ?>

                        <?php foreach ($params['tags'] as $tag): ?>

                            <div class="my-courses-wr__teg"><?= $tag ?></div>

                        <?php endforeach; ?>

                    <?php endif; ?>
                <?php endif; ?>

                <?php if (isset($params['during']) && $params['during']): ?>
                    <p class="my-courses-wr__teg">Курс: <?= $params['during'] ?></p>
                <?php endif; ?>
                
                <?php if (isset($params['educationType']) && $params['educationType']): ?>
                    <p class="my-courses-wr__teg">Формат: <?= $params['educationType'] ?></p>
                <?php endif; ?>
            </div>

            <?php if (isset($params['title']) && $params['title']): ?>
                <p class="my-courses__name"><?= $params['title'] ?></p>
            <?php endif; ?>

            <?php if (isset($params['shortDesc']) && $params['shortDesc']): ?>
                <p class="my-courses__text">
                    <?= $params['shortDesc'] ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="my-courses__content-links">
            <?php if (isset($params['isPaid']) && $params['isPaid']): ?>

                    <?php if (!isset($params['dateStart']) || empty($params['dateStart'])): ?>
                        <a href="<?= get_permalink(655) ?>?courseId=<?= $params['courseId'] ?>" class="my-courses__content-link">Материалы курса</a>

                    <?php elseif (isset($params['dateStart']) && !empty($params['dateStart']) && strtotime('now') >= strtotime($params['dateStart'])): ?>
                        <a href="<?= get_permalink(655) ?>?courseId=<?= $params['courseId'] ?>" class="my-courses__content-link">Материалы курса</a>

                    <?php endif; ?>

                    <?php if (isset($params['chatLink']) && $params['chatLink']): ?>
                        <a href="<?= $params['chatLink'] ?>" class="my-courses__content-link-chat">
                            Чат потока
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="16" cy="16" r="16" fill="#FF9848"/>
                                <rect width="20" height="20" transform="translate(6 6)" fill="#FF9848"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.6074 14.9574C12.2518 12.8405 15.3489 11.445 16.8985 10.7708C21.3229 8.84562 22.2423 8.51118 22.8415 8.50012C22.9733 8.49771 23.2679 8.53189 23.4588 8.69393C23.742 8.9343 23.7436 9.45604 23.7122 9.80135C23.4724 12.4368 22.4349 18.8322 21.9071 21.7838C21.6838 23.0328 21.244 23.4516 20.8184 23.4926C19.8932 23.5816 19.1906 22.8529 18.2945 22.2385C16.8924 21.2769 16.1002 20.6783 14.7391 19.74C13.1661 18.6557 14.1858 18.0597 15.0822 17.0857C15.3168 16.8308 19.3932 12.9519 19.4721 12.6001C19.482 12.556 19.4912 12.392 19.398 12.3054C19.3048 12.2188 19.1674 12.2484 19.0682 12.2719C18.9275 12.3053 16.6875 13.8542 12.3481 16.9185C11.7122 17.3753 11.1363 17.5978 10.6203 17.5862C10.0514 17.5734 8.95725 17.2497 8.1438 16.9731C7.14607 16.6338 6.35308 16.4544 6.42216 15.8782C6.45813 15.578 6.85319 15.2711 7.6074 14.9574Z" fill="white"/>
                            </svg>                                        
                        </a>
                    <?php endif; ?>
                
            <?php else: ?>
                <div class="program__btn program__btn-pay-user-course" data-course-id="<?= $params['courseId'] ?>">
                    <div class="program__btn-name">Оплатить курс</div>
                    <div class="program__btn-arrow">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>

                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>
</div>