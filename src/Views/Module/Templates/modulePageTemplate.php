<div class="my-learning">
    <div class="my-learning__head">
        <div class="learning__head-left">
            <a href="<?= get_permalink(655) ?>?courseId=<?= $params['courseId'] ?? '' ?>" class="learning__head-link">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.5 5L7.5 10L12.5 15" stroke="#58575C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>                                
                Назад к модулям
            </a>
        </div>
    </div>
    <div class="module__head">
        <div class="module__head-info">
            <span><?= $params['countNumber'] ?? 1 ?> модуль</span>
            <h1><?= $params['title'] ?? '' ?></h1>
        </div>
        <div class="module__head-status">
            <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/learning-icon1.svg" alt="">
            <p><?= $params['status'] ?></p>
        </div>
    </div>

    <?php if (isset($params['videoUrl']) && !empty($params['videoUrl'])): ?>
        <a href="<?= $params['videoUrl'] ?>" data-fancybox class="single-teacher__video">
            <div class="single-teacher__video-wr">

                <?php if (isset($params['videoPreviewUrl']) && !empty($params['videoPreviewUrl'])): ?>
                    <img src="<?= $params['videoPreviewUrl'] ?>" alt="" class="single-teacher__img">
                <?php endif; ?>
                
                <div class="single-teacher__shadow"></div>

                <?php if (isset($params['videoTitle']) && !empty($params['videoTitle'])): ?>
                    <p class="single-teacher__text"><?= $params['videoTitle'] ?></p>
                <?php endif; ?>

                <div class="reviews__play">
                    <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/reviews-play1.png" alt="" class="reviews__play-icon1">
                    <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/reviews-play2.png" alt="" class="reviews__play-icon2">
                    <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/reviews-play3.png" alt="" class="reviews__play-icon3">
                </div>
            </div>
        </a>
    <?php endif; ?>

    <?php if (isset($params['files']) && !empty($params['files'])): ?>
        <div class="modules-materials">
            <div class="modules-materials__head">
                <p>Материалы:</p>
                <div class="blog-articles__variables-wr">
                    <div class="blog-articles__variables">
                        <div class="blog-articles__variable" data-variable="longmode">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.40039 4.80002C2.40039 3.66865 2.40039 3.10297 3.80628 2.7515C5.21217 2.40002 7.47491 2.40002 12.0004 2.40002C16.5259 2.40002 18.7886 2.40002 20.1945 2.7515C21.6004 3.10297 21.6004 3.66865 21.6004 4.80002C21.6004 5.9314 21.6004 6.49708 20.1945 6.84855C18.7886 7.20002 16.5259 7.20002 12.0004 7.20002C7.47491 7.20002 5.21217 7.20002 3.80628 6.84855C2.40039 6.49708 2.40039 5.9314 2.40039 4.80002Z" fill="#B9B9BB"/>
                                <path d="M2.40039 12C2.40039 10.8686 2.40039 10.3029 3.80628 9.95145C5.21217 9.59998 7.47491 9.59998 12.0004 9.59998C16.5259 9.59998 18.7886 9.59998 20.1945 9.95145C21.6004 10.3029 21.6004 10.8686 21.6004 12C21.6004 13.1313 21.6004 13.697 20.1945 14.0485C18.7886 14.4 16.5259 14.4 12.0004 14.4C7.47491 14.4 5.21217 14.4 3.80628 14.0485C2.40039 13.697 2.40039 13.1313 2.40039 12Z" fill="#B9B9BB"/>
                                <path d="M2.40039 19.2C2.40039 18.0686 2.40039 17.5029 3.80628 17.1515C5.21217 16.8 7.47491 16.8 12.0004 16.8C16.5259 16.8 18.7886 16.8 20.1945 17.1515C21.6004 17.5029 21.6004 18.0686 21.6004 19.2C21.6004 20.3314 21.6004 20.897 20.1945 21.2485C18.7886 21.6 16.5259 21.6 12.0004 21.6C7.47491 21.6 5.21217 21.6 3.80628 21.2485C2.40039 20.897 2.40039 20.3314 2.40039 19.2Z" fill="#B9B9BB"/>
                                </svg>
                                
                        </div>
                        <div class="blog-articles__variable active" data-variable="shortmode">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.5 6.49963C2.5 4.61402 2.5 3.67121 3.08579 3.08542C3.67157 2.49963 4.61438 2.49963 6.5 2.49963C8.38562 2.49963 9.32843 2.49963 9.91421 3.08542C10.5 3.67121 10.5 4.61402 10.5 6.49963C10.5 8.38525 10.5 9.32806 9.91421 9.91385C9.32843 10.4996 8.38562 10.4996 6.5 10.4996C4.61438 10.4996 3.67157 10.4996 3.08579 9.91385C2.5 9.32806 2.5 8.38525 2.5 6.49963Z" fill="#AFAFB1"/>
                                <path d="M13.5 17.5C13.5 15.6144 13.5 14.6716 14.0858 14.0858C14.6716 13.5 15.6144 13.5 17.5 13.5C19.3856 13.5 20.3284 13.5 20.9142 14.0858C21.5 14.6716 21.5 15.6144 21.5 17.5C21.5 19.3856 21.5 20.3284 20.9142 20.9142C20.3284 21.5 19.3856 21.5 17.5 21.5C15.6144 21.5 14.6716 21.5 14.0858 20.9142C13.5 20.3284 13.5 19.3856 13.5 17.5Z" fill="#AFAFB1"/>
                                <path d="M2.5 17.5C2.5 15.6144 2.5 14.6716 3.08579 14.0858C3.67157 13.5 4.61438 13.5 6.5 13.5C8.38562 13.5 9.32843 13.5 9.91421 14.0858C10.5 14.6716 10.5 15.6144 10.5 17.5C10.5 19.3856 10.5 20.3284 9.91421 20.9142C9.32843 21.5 8.38562 21.5 6.5 21.5C4.61438 21.5 3.67157 21.5 3.08579 20.9142C2.5 20.3284 2.5 19.3856 2.5 17.5Z" fill="#AFAFB1"/>
                                <path d="M13.5 6.49963C13.5 4.61402 13.5 3.67121 14.0858 3.08542C14.6716 2.49963 15.6144 2.49963 17.5 2.49963C19.3856 2.49963 20.3284 2.49963 20.9142 3.08542C21.5 3.67121 21.5 4.61402 21.5 6.49963C21.5 8.38525 21.5 9.32806 20.9142 9.91385C20.3284 10.4996 19.3856 10.4996 17.5 10.4996C15.6144 10.4996 14.6716 10.4996 14.0858 9.91385C13.5 9.32806 13.5 8.38525 13.5 6.49963Z" fill="#AFAFB1"/>
                                </svg>
                                
                        </div>
                    </div>
                </div>
            </div>
            <div class="modules-materials__blocks posts-loop">
            
                <?php foreach ($params['files'] as $key => $file): ?>
                    <?php
                    $fileUrl = $file->getFileUrl() ?? '';
                    $fileTitle = $file->getFileTitle() ?? '';
                    $fileType = $file->getFileType() ?? '';
                    $fileSize = $file->getFileSizeKb() ?? '';
                    ?>

                    <div class="modules-materials__block">
                        <div class="modules-materials__block-number">
                            <p>Задание <?= $key + 1 ?></p>
                        </div>
                        <a href="<?= $fileUrl ?>" download class="modules-materials__block-info">
                            <img src="<?= get_template_directory_uri(  ) ?>/static/imgs/icons/modules-materials__icon.svg" alt="" class="modules-materials__block-icon">
                            <div class="modules-materials__block-content">
                                <p class="modules-materials__block-name"><?= $fileTitle ?></p>

                                <?php if (!empty($fileType) && !empty($fileSize)): ?>
                                    <p class="modules-materials__block-weight"><?= $fileType ?>: <?= $fileSize ?> Кб.</p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>

                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>


    <div class="homework">
        <div class="homework__head">
            <div class="homework__head-info">
                <p class="homework__name">Домашнее задание:</p>

                <?php if (isset($params['loadedHomework']) && !empty($params['loadedHomework'])): ?>

            </div>
                    <div class="blog-articles__variables-wr">
                        <div class="blog-articles__variables">
                            <div class="blog-articles__variable" data-variable="longmode">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.40039 4.80002C2.40039 3.66865 2.40039 3.10297 3.80628 2.7515C5.21217 2.40002 7.47491 2.40002 12.0004 2.40002C16.5259 2.40002 18.7886 2.40002 20.1945 2.7515C21.6004 3.10297 21.6004 3.66865 21.6004 4.80002C21.6004 5.9314 21.6004 6.49708 20.1945 6.84855C18.7886 7.20002 16.5259 7.20002 12.0004 7.20002C7.47491 7.20002 5.21217 7.20002 3.80628 6.84855C2.40039 6.49708 2.40039 5.9314 2.40039 4.80002Z" fill="#B9B9BB"/>
                                    <path d="M2.40039 12C2.40039 10.8686 2.40039 10.3029 3.80628 9.95145C5.21217 9.59998 7.47491 9.59998 12.0004 9.59998C16.5259 9.59998 18.7886 9.59998 20.1945 9.95145C21.6004 10.3029 21.6004 10.8686 21.6004 12C21.6004 13.1313 21.6004 13.697 20.1945 14.0485C18.7886 14.4 16.5259 14.4 12.0004 14.4C7.47491 14.4 5.21217 14.4 3.80628 14.0485C2.40039 13.697 2.40039 13.1313 2.40039 12Z" fill="#B9B9BB"/>
                                    <path d="M2.40039 19.2C2.40039 18.0686 2.40039 17.5029 3.80628 17.1515C5.21217 16.8 7.47491 16.8 12.0004 16.8C16.5259 16.8 18.7886 16.8 20.1945 17.1515C21.6004 17.5029 21.6004 18.0686 21.6004 19.2C21.6004 20.3314 21.6004 20.897 20.1945 21.2485C18.7886 21.6 16.5259 21.6 12.0004 21.6C7.47491 21.6 5.21217 21.6 3.80628 21.2485C2.40039 20.897 2.40039 20.3314 2.40039 19.2Z" fill="#B9B9BB"/>
                                    </svg>
                                    
                            </div>
                            <div class="blog-articles__variable active" data-variable="shortmode">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.5 6.49963C2.5 4.61402 2.5 3.67121 3.08579 3.08542C3.67157 2.49963 4.61438 2.49963 6.5 2.49963C8.38562 2.49963 9.32843 2.49963 9.91421 3.08542C10.5 3.67121 10.5 4.61402 10.5 6.49963C10.5 8.38525 10.5 9.32806 9.91421 9.91385C9.32843 10.4996 8.38562 10.4996 6.5 10.4996C4.61438 10.4996 3.67157 10.4996 3.08579 9.91385C2.5 9.32806 2.5 8.38525 2.5 6.49963Z" fill="#AFAFB1"/>
                                    <path d="M13.5 17.5C13.5 15.6144 13.5 14.6716 14.0858 14.0858C14.6716 13.5 15.6144 13.5 17.5 13.5C19.3856 13.5 20.3284 13.5 20.9142 14.0858C21.5 14.6716 21.5 15.6144 21.5 17.5C21.5 19.3856 21.5 20.3284 20.9142 20.9142C20.3284 21.5 19.3856 21.5 17.5 21.5C15.6144 21.5 14.6716 21.5 14.0858 20.9142C13.5 20.3284 13.5 19.3856 13.5 17.5Z" fill="#AFAFB1"/>
                                    <path d="M2.5 17.5C2.5 15.6144 2.5 14.6716 3.08579 14.0858C3.67157 13.5 4.61438 13.5 6.5 13.5C8.38562 13.5 9.32843 13.5 9.91421 14.0858C10.5 14.6716 10.5 15.6144 10.5 17.5C10.5 19.3856 10.5 20.3284 9.91421 20.9142C9.32843 21.5 8.38562 21.5 6.5 21.5C4.61438 21.5 3.67157 21.5 3.08579 20.9142C2.5 20.3284 2.5 19.3856 2.5 17.5Z" fill="#AFAFB1"/>
                                    <path d="M13.5 6.49963C13.5 4.61402 13.5 3.67121 14.0858 3.08542C14.6716 2.49963 15.6144 2.49963 17.5 2.49963C19.3856 2.49963 20.3284 2.49963 20.9142 3.08542C21.5 3.67121 21.5 4.61402 21.5 6.49963C21.5 8.38525 21.5 9.32806 20.9142 9.91385C20.3284 10.4996 19.3856 10.4996 17.5 10.4996C15.6144 10.4996 14.6716 10.4996 14.0858 9.91385C13.5 9.32806 13.5 8.38525 13.5 6.49963Z" fill="#AFAFB1"/>
                                    </svg>
                                    
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <p class="homework__head-text">Загрузите домашнее задание и наш преподаватель обязательно проверит его и даст оценку </p>

                    </div>
                <?php endif; ?>
        </div>

        <?php
        if (isset($params['userProgressId']) && !empty($params['userProgressId'])) {
            $homeworkRenderService = new \app\src\Views\Module\Service\HomeworkRenderService(
                new \app\src\Repositories\Homework\HomeworkRepository()
            );
            ?>

            <div class="homework__blocks modules-materials__blocks posts-loop">
                <?php $homeworkRenderService->renderHomeworksCardsList($params['userProgressId']); ?>
            </div>
            
        <?php
        }
        ?>
        

        <label class="homework__btn-wr">
            <input type="file" name="upload-homework" multiple>
            <div class="homework__btn">
                Загрузить домашку
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 15C3 17.8284 3 19.2426 3.87868 20.1213C4.75736 21 6.17157 21 9 21H15C17.8284 21 19.2426 21 20.1213 20.1213C21 19.2426 21 17.8284 21 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 16V3M12 3L16 7.375M12 3L8 7.375" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>                            
            </div>
        </label>
    </div>
</div>