<?php
$homeworkId = $homework->getId();
$fileStatus = $homework->getStatus() ?? '';
$fileStatusIconUrl = $homework->getStatusIconUrl() ?? '';
$fileName = $homework->getFileName() ?? '';
$fileType = $homework->getFileType() ?? '';
$fileSize = $homework->getFileSizeKb() ?? '';
$fileUrl = $homework->getFileUrl() ?? '';

$comment = $homework->getTeacherComment() ?? '';
?>

<div class="homework__block">
    <div class="homework__status">
        <img src="<?= $fileStatusIconUrl ?>" alt="learning-icon5">
        <p><?= $fileStatus ?></p>
    </div>
    <div class="homework__block-wr">
        <span class="homework__block-number">Документ <?= $key + 1 ?></span>

        <p class="homework__block-name"><?= $fileName ?></p>

        <?php if (!empty($fileType) && !empty($fileSize)): ?>
            <p class="homework__block-weight"><?= $fileType ?>: <?= $fileSize ?> Кб.</p>
        <?php endif; ?>

        <div class="homework__block-btns">
            <a href="<?= $fileUrl ?>" class="homework__block-btn-look homework__block-btn">Посмотреть</a>
            <!-- <button class="homework__block-btn-del homework__block-btn" data-id="<?= $homeworkId ?>">
                Удалить
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.0816 6.27377H3.91579L4.63829 13.7047C4.71054 14.4493 5.32017 15.0166 6.04786 15.0166H10.9495C11.6772 15.0166 12.2869 14.4493 12.3591 13.7047L13.0816 6.27377ZM5.66536 4.33091H3.30425C3.04359 4.33091 2.83203 4.54851 2.83203 4.81663C2.83203 5.08474 3.04359 5.30234 3.30425 5.30234H13.6931C13.9538 5.30234 14.1654 5.08474 14.1654 4.81663C14.1654 4.54851 13.9538 4.33091 13.6931 4.33091H11.332V2.87377C11.332 2.06894 10.6978 1.41663 9.91536 1.41663C9.09228 1.41663 7.90511 1.41663 7.08203 1.41663C6.29956 1.41663 5.66536 2.06894 5.66536 2.87377V4.33091ZM10.3876 4.33091H6.60981V2.87377C6.60981 2.60565 6.82136 2.38805 7.08203 2.38805H9.91536C10.176 2.38805 10.3876 2.60565 10.3876 2.87377V4.33091Z" fill="#FF9848"/>
                </svg>                                            
            </button> -->
            <select 
                name="homework-status-<?= $homeworkId ?>" 
                id="homework-status-<?= $homeworkId ?>" 
                class="homework-status-admin"
                data-user-id="<?= $_GET['userId'] ?>"
                data-homework-id="<?= $homeworkId ?>"
                data-course-id="<?= $_GET['courseId'] ?? '' ?>"
            >
                <option value="Принято" <?= $fileStatus == 'Принято' ? 'selected' : '' ?>>Принято</option>
                <option value="На проверке" <?= $fileStatus == 'На проверке' ? 'selected' : '' ?>>На проверке</option>
                <option value="Отклонено" <?= $fileStatus == 'Отклонено' ? 'selected' : '' ?>>Отклонено</option>
            </select>
        </div>
        
    </div>

    <textarea 
        name="homework-moder-comment" 
        class="amdin-homework-moder-comment" 
        placeholder="Комментарий модератора..."
        data-homework-id="<?= $homeworkId ?>"
    ><?= !empty($comment) ? $comment : '' ?></textarea>
</div>