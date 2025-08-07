<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "buletin".
 *
 * @property int $buletin_id
 * @property string $title
 * @property string $message
 * @property string $file_attachment
 * @property string|null $created_at
 * @property int $user_id
 *
 * @property User $user
 */
class Buletin extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'buletin';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at'], 'default', 'value' => null],
            [['title', 'message', 'file_attachment', 'user_id'], 'required'],
            [['message'], 'string'],
            [['created_at'], 'safe'],
            [['user_id'], 'integer'],
            [['title', 'file_attachment'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'buletin_id' => 'Buletin ID',
            'title' => 'Title',
            'message' => 'Message',
            'file_attachment' => 'File Attachment',
            'created_at' => 'Created At',
            'user_id' => 'User ID',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
