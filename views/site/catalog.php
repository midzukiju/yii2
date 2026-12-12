<?php

use app\models\Bike;
use app\models\BikeStatus;
use app\models\BikeType;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$this->title = 'Каталог';
$this->params['breadcrumbs'][] = $this->title;

$types = ArrayHelper::map(BikeType::find()->all(), 'id', 'type');
$statuses = ArrayHelper::map(BikeStatus::find()->all(), 'id', 'status');
$bikes = Bike::find()->all();

$this->registerCss(<<<CSS
.catalog h1 { color:#03350b; margin-bottom:6px; }
.catalog .sub { color:#455449; margin-bottom:24px; }
.catalog .bike-card { background:#fff; border-radius:16px; overflow:hidden; height:100%; display:flex; flex-direction:column;
    box-shadow:0 8px 30px rgba(3,53,11,.12); transition:transform .15s; }
.catalog .bike-card:hover { transform:translateY(-4px); }
.catalog .bike-img { height:200px; background:linear-gradient(135deg,#1b7a2f,#03350b); display:flex; align-items:center;
    justify-content:center; color:rgba(255,255,255,.8); font-size:3rem; }
.catalog .bike-img img { width:100%; height:100%; object-fit:cover; }
.catalog .bike-body { padding:20px; display:flex; flex-direction:column; flex-grow:1; }
.catalog .bike-body h3 { font-size:1.25rem; color:#03350b; margin:0 0 8px; }
.catalog .tag { display:inline-block; padding:3px 12px; border-radius:999px; font-size:.8rem; font-weight:600; background:#eef6ef; color:#1b7a2f; margin-right:6px; }
.catalog .tag.status { background:#d7f0dc; }
.catalog .bike-body .spacer { flex-grow:1; }
.catalog .btn-rent { display:block; margin-top:16px; background:#1b7a2f; color:#fff; border-radius:10px; padding:10px; text-align:center; font-weight:600; }
.catalog .btn-rent:hover { background:#03350b; color:#fff; text-decoration:none; }
CSS);
?>

<div class="catalog">
    <h1>Каталог электровелосипедов</h1>
    <p class="sub">Выберите модель и оформите аренду за пару минут</p>

    <div class="row">
        <?php foreach ($bikes as $bike): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="bike-card">
                    <div class="bike-img">
                        <?php if ($bike->image && !is_numeric($bike->image)): ?>
                            <?= Html::img('@web/images/' . $bike->image, ['alt' => $bike->name]) ?>
                        <?php else: ?>
                            ⚡
                        <?php endif; ?>
                    </div>
                    <div class="bike-body">
                        <h3><?= Html::encode($bike->name) ?></h3>
                        <div>
                            <span class="tag"><?= Html::encode($types[$bike->type_id] ?? 'Тип не указан') ?></span>
                            <span class="tag status"><?= Html::encode($statuses[$bike->status_id] ?? '') ?></span>
                        </div>
                        <div class="spacer"></div>
                        <?= Html::a('Арендовать', ['/rental/create', 'bike_id' => $bike->id], ['class' => 'btn-rent']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>