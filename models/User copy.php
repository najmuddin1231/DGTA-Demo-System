<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    const ROLE_USER = 'user'; // You can define your roles here

    public static function tableName()
    {
        return '{{%user}}'; // The name of your table in the database
    }

    // Rules for validation
    public function rules()
    {
        return [
            [['id', 'username', 'password_hash', 'name', 'department', 'rank', 'roles', 'designation', 'auth_key', 'updated_at', 'is_signed', 'account_status'], 'required'],
            [['id', 'updated_at', 'is_signed', 'account_status'], 'integer'],
            [['created_at'], 'safe'],
            [['username', 'password_hash', 'name', 'department', 'rank', 'roles', 'designation'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['id'], 'unique'],
        ];
    }

    // IdentityInterface methods for authentication
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->getSecurity()->validatePassword($password, $this->password_hash);
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }
}
