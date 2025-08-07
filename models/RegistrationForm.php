<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\User;

class RegistrationForm extends Model
{
    public $username;
    public $password;
    public $name;
    public $department;
    public $rank;
    public $roles;
    public $designation;

    public function rules()
    {
        return [
            [['username', 'password', 'name', 'department', 'rank', 'roles', 'designation'], 'required'],
            [['username', 'name', 'department', 'rank', 'roles', 'designation'], 'string'],
            ['password', 'string', 'min' => 6],
            ['username', 'unique', 'targetClass' => '\app\models\User', 'message' => 'This username has already been taken.'],
        ];
    }
}
