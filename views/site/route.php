<?php

use yii\helpers\Html;

$this->title = 'Маршруты';
$this->params['breadcrumbs'][] = $this->title;

// названия, расстояния и описания замените на свои
$routes = [
    [
        'name' => 'Городской парк',
        'km' => '12 км', 'time' => '1 ч', 'level' => 'Лёгкий', 'levelClass' => 'easy',
        'text' => 'Спокойная прогулка по аллеям и набережной. Подходит для первого раза и для всей семьи.',
        'img' => 'route1.jpg', 'icon' => '🌳', 'bg' => 'linear-gradient(135deg,#43a047,#1b5e20)',
    ],
    [
        'name' => 'Вдоль реки',
        'km' => '25 км', 'time' => '2 ч', 'level' => 'Средний', 'levelClass' => 'medium',
        'text' => 'Ровная дорога с видами на воду, мостами и удобными местами для отдыха и фото.',
        'img' => 'route3.jpg', 'icon' => '🌊', 'bg' => 'linear-gradient(135deg,#29b6f6,#01579b)',
    ],
    [
        'name' => 'Лесная тропа',
        'km' => '18 км', 'time' => '1,5 ч', 'level' => 'Сложный', 'levelClass' => 'hard',
        'text' => 'Грунтовые дорожки, небольшие подъёмы и свежий воздух. Электропривод поможет на склонах.',
        'img' => 'route2.jpg', 'icon' => '🌲', 'bg' => 'linear-gradient(135deg,#6d4c41,#2e7d32)',
    ],
    [
        'name' => 'Исторический центр',
        'km' => '15 км', 'time' => '1,5 ч', 'level' => 'Лёгкий', 'levelClass' => 'easy',
        'text' => 'Площади, старые улицы и главные достопримечательности города без пробок и парковок.',
        'img' => 'route4.jpg', 'icon' => '🏛️', 'bg' => 'linear-gradient(135deg,#ffb74d,#e65100)',
    ],
];

$this->registerCss(<<<CSS
.routes h1 { color:#03350b; margin-bottom:6px; }
.routes .sub { color:#455449; margin-bottom:28px; }

.routes .route-item { background:#fff; border-radius:18px; overflow:hidden; height:100%; display:flex; flex-direction:column;
    box-shadow:0 8px 30px rgba(3,53,11,.12); transition:transform .2s, box-shadow .2s; }
.routes .route-item:hover { transform:translateY(-5px); box-shadow:0 14px 36px rgba(3,53,11,.2); }

.routes .route-img { position:relative; height:230px; display:flex; align-items:center; justify-content:center;
    font-size:5rem; color:rgba(255,255,255,.9); overflow:hidden; }
.routes .route-img img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition:transform .4s; }
.routes .route-item:hover .route-img img { transform:scale(1.05); }
.routes .route-img::after { content:''; position:absolute; inset:0; background:linear-gradient(transparent 55%, rgba(0,0,0,.35)); }

.routes .level { position:absolute; top:14px; left:14px; z-index:2; padding:5px 14px; border-radius:999px;
    font-size:.8rem; font-weight:700; color:#fff; }
.routes .level.easy   { background:#2e9e45; }
.routes .level.medium { background:#f29d0c; }
.routes .level.hard   { background:#d9432f; }

.routes .route-title { position:absolute; left:18px; bottom:14px; z-index:2; margin:0; color:#fff; font-size:1.5rem;
    text-shadow:0 2px 8px rgba(0,0,0,.45); }

.routes .route-body { padding:20px 22px 22px; display:flex; flex-direction:column; flex-grow:1; }
.routes .facts { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px; }
.routes .fact { background:#eef6ef; color:#1b7a2f; border-radius:10px; padding:6px 14px; font-size:.88rem; font-weight:600; }
.routes .route-body p { color:#455449; flex-grow:1; margin-bottom:18px; }
.routes .btn-rent { display:block; background:#1b7a2f; color:#fff; border-radius:10px; padding:11px; text-align:center; font-weight:600; }
.routes .btn-rent:hover { background:#03350b; color:#fff; text-decoration:none; }
CSS);
?>

<div class="routes">
    <h1>Маршруты</h1>
    <p class="sub">Готовые маршруты для прогулок на электровелосипеде</p>

    <div class="row">
        <?php foreach ($routes as $r): ?>
            <?php $hasPhoto = file_exists(Yii::getAlias('@webroot/images/' . $r['img'])); ?>
            <div class="col-md-6 mb-4">
                <div class="route-item">
                    <div class="route-img" style="background:<?= $r['bg'] ?>">
                        <?php if ($hasPhoto): ?>
                            <?= Html::img('@web/images/' . $r['img'], ['alt' => $r['name']]) ?>
                        <?php else: ?>
                            <?= $r['icon'] ?>
                        <?php endif; ?>
                        <span class="level <?= $r['levelClass'] ?>"><?= Html::encode($r['level']) ?></span>
                        <h3 class="route-title"><?= Html::encode($r['name']) ?></h3>
                    </div>
                    <div class="route-body">
                        <div class="facts">
                            <span class="fact"> <?= Html::encode($r['km']) ?></span>
                            <span class="fact"> <?= Html::encode($r['time']) ?></span>
                        </div>
                        <p><?= Html::encode($r['text']) ?></p>
                        <?= Html::a('Арендовать велосипед', ['/rental/create'], ['class' => 'btn-rent']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>