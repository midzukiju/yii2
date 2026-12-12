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
            <?= Html::a('Арендовать электровелосипед', ['/rental/create'], ['class' => 'btn btn-lg btn-primary-action pulse-button']) ?>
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
                        <?= Html::a('Арендовать', ['/rental/create'], ['class' => 'btn btn-outline-secondary btn-block']) ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <h2 class="h3 mb-4">Популярные маршруты</h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route1.jpg') ?>" class="card-img-top route-card-img" alt="Городской парк">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Городской парк — 12 км</h3>
                            <p class="card-text">Спокойная прогулка по аллеям и набережной. Подходит для первого раза и для всей семьи.</p>
                            <?= Html::a('Арендовать велосипед', ['/rental/create'], ['class' => 'btn btn-primary-action btn-block mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route3.jpg') ?>" class="card-img-top route-card-img" alt="Вдоль реки">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Вдоль реки — 25 км</h3>
                            <p class="card-text">Ровная дорога с видами на воду, мостами и удобными местами для отдыха и фото.</p>
                            <?= Html::a('Арендовать велосипед', ['/rental/create'], ['class' => 'btn btn-primary-action btn-block mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card route-card h-100">
                        <img src="<?= Url::to('@web/images/route2.jpg') ?>" class="card-img-top route-card-img" alt="Лесная тропа">
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Лесная тропа — 18 км</h3>
                            <p class="card-text">Грунтовые дорожки, небольшие подъёмы и свежий воздух. Электропривод поможет на склонах.</p>
                            <?= Html::a('Арендовать велосипед', ['/rental/create'], ['class' => 'btn btn-primary-action btn-block mt-auto']) ?>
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