<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bug_report".
 *
 * @property int $report_id
 * @property string $title
 * @property string|null $description
 * @property string|null $file_attachment
 * @property string $status
 * @property string $created_at
 * @property int|null $user_id
 *
 * @property User $user
 */
class BugReport extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bug_report';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['description', 'status'], 'string'],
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
            'report_id' => 'Report ID',
            'title' => 'Title',
            'description' => 'Description',
            'file_attachment' => 'File Attachment',
            'status' => 'Status',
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
