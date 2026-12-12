<?php

use yii\grid\GridView;
use yii\helpers\Html;

$isAdmin = Yii::$app->user->identity->isAdmin();
$this->title = $isAdmin ? 'Все аренды' : 'Мои аренды';
if ($isAdmin) {
    $this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
}
$this->params['breadcrumbs'][] = $isAdmin ? 'Все аренды' : 'Аренда';

$this->registerCss(<<<CSS
.rental-index .page-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:20px; }
.rental-index .page-head h1 { margin:0; font-size:2rem; color:#03350b; }
.rental-index .btn-new { background:#1b7a2f; color:#fff; border-radius:10px; padding:10px 22px; font-weight:600; }
.rental-index .btn-new:hover { background:#03350b; color:#fff; }

.rental-index .table-card { background:#fff; border-radius:16px; padding:12px; box-shadow:0 8px 30px rgba(3,53,11,.12); overflow-x:auto; }
.rental-index table { width:100%; margin:0; border-collapse:separate; border-spacing:0 8px; }
.rental-index thead th { background:#eef6ef; color:#03350b; font-size:.8rem; text-transform:uppercase; letter-spacing:.04em; padding:12px 16px; border:0; white-space:nowrap; }
.rental-index thead th a { color:#03350b; text-decoration:none; }
.rental-index tbody td { background:#f7fbf8 !important; padding:14px 16px; border:0; vertical-align:middle; }
.rental-index tbody td:first-child { border-radius:10px 0 0 10px; color:#6c757d; }
.rental-index tbody td:last-child { border-radius:0 10px 10px 0; text-align:right; white-space:nowrap; }
.rental-index tbody tr:hover td { background:#e8f4ea !important; }
.rental-index .bike-name { font-weight:600; color:#03350b; }

.rental-index .status-badge { display:inline-block; padding:4px 12px; border-radius:999px; font-size:.82rem; font-weight:600; }
.rental-index .badge-on  { background:#d7f0dc; color:#1b7a2f; }
.rental-index .badge-off { background:#e9ecef; color:#6c757d; }

.rental-index .actions-cell a { display:inline-block; margin-left:4px; padding:6px 8px; border-radius:8px; color:#1b7a2f; }
.rental-index .actions-cell a:hover { background:#d7f0dc; }

.rental-index .table-foot { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding:8px 8px 4px; color:#6c757d; font-size:.9rem; }
.rental-index .table-foot .pagination { margin:0; }
.rental-index .table-foot .page-link { color:#1b7a2f; }
.rental-index .table-foot .page-item.active .page-link { background:#1b7a2f; border-color:#1b7a2f; color:#fff; }
CSS);
?>

<div class="rental-index">

    <div class="page-head">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('+ Оформить аренду', ['create'], ['class' => 'btn btn-new']) ?>
    </div>

    <div class="table-card">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n<div class=\"table-foot\">{summary}{pager}</div>",
            'summary' => 'Показано <b>{begin}-{end}</b> из <b>{totalCount}</b>',
            'emptyText' => 'Заявок пока нет. Нажмите «Оформить аренду», чтобы создать первую.',
            'tableOptions' => ['class' => 'table'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'header' => '№'],
                [
                    'attribute' => 'user_id',
                    'label' => 'Пользователь',
                    'value' => 'user.email',
                    'visible' => $isAdmin,
                ],
                [
                    'attribute' => 'bike_id',
                    'label' => 'Велосипед',
                    'value' => 'bike.name',
                    'contentOptions' => ['class' => 'bike-name'],
                ],
                [
                    'attribute' => 'start_time',
                    'label' => 'Начало',
                    'format' => ['datetime', 'php:d.m.Y H:i'],
                ],
                [
                    'attribute' => 'end_time',
                    'label' => 'Окончание',
                    'format' => ['datetime', 'php:d.m.Y H:i'],
                ],
                [
                    'attribute' => 'status_id',
                    'label' => 'Статус',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $class = $model->status_id == 1 ? 'badge-on' : 'badge-off';
                        return Html::tag('span', Html::encode($model->status->status), ['class' => 'status-badge ' . $class]);
                    },
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => '',
                    'contentOptions' => ['class' => 'actions-cell'],
                ],
            ],
        ]) ?>
    </div>

</div>