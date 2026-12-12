<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $email;
    public $phone;
    public $password;

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class],
            ['phone', 'string', 'max' => 20],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function signup()
{
    if (!$this->validate()) {
        return null;
    }

    $user = new User();
    $user->email = $this->email;
    $user->phone = $this->phone;
    $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
    $user->role_id = 1; // обычный пользователь

    if (!$user->save()) {
        $this->addError('email', 'Не удалось сохранить: ' . json_encode($user->errors, JSON_UNESCAPED_UNICODE));
        return null;
    }

    return $user;
}
}