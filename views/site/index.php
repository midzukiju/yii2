<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */

$this->title = 'Аренда электровелосипедов и эко-тропы';
?>
<div class="site-index">

    <section class="hero-banner mb-5">
        <div class="hero-overlay">
            <h1 class="display-4">Арендуйте электровелосипед и откройте эко-тропы</h1>
            <p class="lead">Готовые маршруты по живописным местам и надёжная техника для комфортной поездки.</p>
            <div class="hero-actions mt-4">
                <?= Html::a('Арендовать электровелосипед', ['/site/rent'], ['class' => 'btn btn-lg btn-primary-action']) ?>
                <?= Html::a('Маршруты', ['/site/route'], ['class' => 'btn btn-lg btn-secondary-action']) ?>
            </div>
        </div>
    </section>

    <div class="body-content">

        <section class="mb-5">
            <h2 class="h3 mb-4">Преимущества сервиса</h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="feature-box h-100">
                        <h3 class="h5">Запас хода до 80 км</h3>
                        <p>Аккумуляторы рассчитаны на долгие прогулки за городом без подзарядки на полпути.</p>
                        <?= Html::a('Смотреть каталог', ['/site/catalog'], ['class' => 'btn btn-outline-secondary mt-auto']) ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-box h-100">
                        <h3 class="h5">Готовые эко-маршруты</h3>
                        <p>Проверенные треки разной сложности с описанием покрытия и точек отдыха.</p>
                        <?= Html::a('Выбрать маршрут', ['/site/route'], ['class' => 'btn btn-outline-secondary mt-auto']) ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-box h-100">
                        <h3 class="h5">Всё включено в аренду</h3>
                        <p>Выдаём заряженный велосипед, шлем, замок и подскажем настройки перед стартом.</p>
                        <?= Html::a('Условия аренды', ['/site/rent'], ['class' => 'btn btn-outline-secondary mt-auto']) ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-4">Популярные маршруты</h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route-1.jpg') ?>" class="card-img-top route-card-img" alt="Лесной маршрут">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Сосновая тропа — 18 км</h3>
                            <p class="card-text">Спокойный маршрут по лесным дорожкам для прогулки в комфортном темпе.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route-2.jpg') ?>" class="card-img-top route-card-img" alt="Маршрут по холмам">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Холмы и смотровые — 32 км</h3>
                            <p class="card-text">Маршрут с подъёмами, где электромотор помогает ехать ровно и без перегрузки.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route-3.jpg') ?>" class="card-img-top route-card-img" alt="Маршрут вдоль реки">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Берег и каньон — 45 км</h3>
                            <p class="card-text">Длинный маршрут на целый день с видами на воду и природные участки.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-block p-4 p-md-5 rounded text-center">
            <h2 class="h3 mb-2">Запланируйте поездку на ближайшие выходные</h2>
            <p class="mb-4">Выберите модель и время проката — подготовим велосипед к вашему приезду.</p>
            <?= Html::a('Перейти к аренде', ['/site/rent'], ['class' => 'btn btn-lg btn-primary-action']) ?>
        </section>

    </div>

</div>