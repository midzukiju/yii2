<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$users = ArrayHelper::map(\app\models\User::find()->all(), 'id', 'email');
$bikes = ArrayHelper::map(\app\models\Bike::find()->all(), 'id', 'name');
$statuses = ArrayHelper::map(\app\models\RentalStatus::find()->all(), 'id', 'status');
?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя']) ?>
<?= $form->field($model, 'bike_id')->dropDownList($bikes, ['prompt' => 'Выберите велосипед']) ?>
<?= $form->field($model, 'status_id')->dropDownList($statuses, ['prompt' => 'Выберите статус']) ?>
<?= $form->field($model, 'start_time')->input('datetime-local') ?>
<?= $form->field($model, 'end_time')->input('datetime-local') ?>

<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>

<?php ActiveForm::end(); ?>

<?php if (Yii::$app->user->identity->isAdmin()): ?>
    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя'])->label('Пользователь') ?>
<?php endif; ?>

<?php if (Yii::$app->user->identity->isAdmin()): ?>
    <?= $form->field($model, 'status_id')->dropDownList($statuses, ['prompt' => 'Выберите статус']) ?>
<?php endif; ?>