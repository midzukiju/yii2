<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Вход';
?>
<div class="auth-card">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="auth-sub">Войдите, чтобы арендовать электровелосипед</p>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
    ]); ?>

        <?= $form->field($model, 'username')->textInput(['autofocus' => true])->label('Email') ?>

        <?= $form->field($model, 'password')->passwordInput()->label('Пароль') ?>

        <?= $form->field($model, 'rememberMe')->checkbox()->label('Запомнить меня') ?>

        <?= Html::submitButton('Войти', [
    'class' => 'btn btn-auth',
    'name' => 'login-button',
    'style' => 'background-color:#1b7a2f;color:#fff;border:0;width:100%;border-radius:10px;padding:11px;font-weight:600;',
]) ?>

    <?php ActiveForm::end(); ?>

    <p class="auth-link">Нет аккаунта? <?= Html::a('Зарегистрироваться', ['/site/signup']) ?></p>
</div>