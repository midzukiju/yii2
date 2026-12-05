<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Каталог';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-catalog">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="body-content">
    <section class="mb-5">
            <h2 class="h3 mb-4">Наши электровелосипеды</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <img src="<?= Url::to('@web/images/bike-1.webp') ?>" class="card-img-top route-card-img" >
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Дальний ход</h3>
                            <p class="card-text">Увеличенный запас батареи для длинных маршрутов на весь день.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <img src="<?= Url::to('@web/images/bike-2.jpg') ?>" class="card-img-top route-card-img" >
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Город и лес</h3>
                            <p class="card-text">Лёгкая управляемость для выезда из города на природные тропинки.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <img src="<?= Url::to('@web/images/bike-3.webp') ?>" class="card-img-top route-card-img" >
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title">Лесной круизер</h3>
                            <p class="card-text">Плавный ход для неспешных прогулок по паркам и ровным тропам.</p>
                            <?= Html::a('Подробнее', ['/site/route'], ['class' => 'btn btn-primary-action mt-auto']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    
</div>
