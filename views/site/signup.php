<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>

<div class="auth-card">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="auth-sub">Создайте аккаунт за минуту</p>

    <?php $form = ActiveForm::begin([
        'id' => 'signup-form',
        'action' => ['/site/signup'],
        'method' => 'post',
        'enableClientValidation' => false,
    ]); ?>

        <?= $form->errorSummary($model) ?>

        <?= $form->field($model, 'email')->label('Email') ?>
        <?= $form->field($model, 'phone')->label('Телефон') ?>
        <?= $form->field($model, 'password')->passwordInput()->label('Пароль') ?>

        <?= Html::submitButton('Зарегистрироваться', [
            'class' => 'btn btn-primary btn-auth',
            'style' => 'background-color:#1b7a2f;color:#fff;border:0;width:100%;border-radius:10px;padding:11px;font-weight:600;',
        ]) ?>

    <?php ActiveForm::end(); ?>

    <p class="auth-link">Уже есть аккаунт? <?= Html::a('Войти', ['/site/login']) ?></p>
</div>