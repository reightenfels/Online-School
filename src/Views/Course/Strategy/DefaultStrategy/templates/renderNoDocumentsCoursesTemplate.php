<?php
global $params;
?>

<div class="my-courses__doc">
    <p class="my-courses__doc-neme">Для доступа к курсам загрузите документы об образовании</p>
    <p class="my-courses__doc-text">Если документы уже загружены, ожидайте проверки документов</p>

    <a href="<?= $params['url'] ?>" class="program__btn">
        <div class="program__btn-name">Загрузить документы</div>
        <div class="program__btn-arrow">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 17L17 7M17 7H7M17 7V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>

        </div>
    </a>
</div>
