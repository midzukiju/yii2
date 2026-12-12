<?php

use yii\helpers\Html;

$this->title = 'Административная панель';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.admin-index h1 { color:#03350b; margin-bottom:6px; }
.admin-index .sub { color:#6c757d; margin-bottom:24px; }
.admin-index .admin-tile { display:block; background:#fff; border-radius:16px; padding:22px; height:100%;
    box-shadow:0 8px 30px rgba(3,53,11,.12); color:#03350b; font-weight:600; text-decoration:none; }
.admin-index .admin-tile:hover { background:#1b7a2f; color:#fff; text-decoration:none; }
.admin-index .admin-tile small { display:block; font-weight:400; opacity:.75; margin-top:4px; }
.admin-index h2 { font-size:1.1rem; color:#03350b; margin:28px 0 14px; }
CSS);
?>

<div class="admin-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p class="sub">Выберите раздел для управления</p>

    <div class="row">
        <div class="col-md-4 mb-3">
            <?= Html::a('Заявки на аренду<small>Все заявки пользователей</small>', ['/rental/index'], ['class' => 'admin-tile']) ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= Html::a('Пользователи<small>Аккаунты и роли</small>', ['/user/index'], ['class' => 'admin-tile']) ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= Html::a('Электровелосипеды<small>Каталог техники</small>', ['/bike/index'], ['class' => 'admin-tile']) ?>
        </div>
    </div>

    <h2>Справочники</h2>

    <div class="row">
        <div class="col-md-3 col-6 mb-3">
            <?= Html::a('Типы велосипедов', ['/bike-type/index'], ['class' => 'admin-tile']) ?>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <?= Html::a('Статусы велосипедов', ['/bike-status/index'], ['class' => 'admin-tile']) ?>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <?= Html::a('Статусы аренды', ['/rental-status/index'], ['class' => 'admin-tile']) ?>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <?= Html::a('Роли', ['/role/index'], ['class' => 'admin-tile']) ?>
        </div>
    </div>

</div>