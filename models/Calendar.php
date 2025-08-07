<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "calendar".
 *
 * @property int $id
 * @property string $title
 * @property string|null $location
 * @property string|null $type
 * @property string $start_datetime
 * @property string $end_datetime
 * @property string|null $eligibility
 * @property string $created_at
 * @property int|null $user_id
 *
 * @property User $user
 */
class Calendar extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'calendar';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'start_datetime', 'end_datetime'], 'required'],
            [['start_datetime', 'end_datetime', 'created_at'], 'safe'],
            [['eligibility'], 'string'],
            [['user_id'], 'integer'],
            [['title', 'location'], 'string', 'max' => 255],
            [['type'], 'string', 'max' => 100],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'location' => 'Location',
            'type' => 'Type',
            'start_datetime' => 'Start Datetime',
            'end_datetime' => 'End Datetime',
            'eligibility' => 'Eligibility',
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


    public static function getTypeList()
    {
        return [
            'PH' => 'Public Holiday',
            'ED' => 'Event Date',
        ];
    }

    public static function getEligibilityList()
    {
        return [
            'AMP' => 'All Military Personnel',
            'CO' => 'Commissioned Officers',
            'NCO' => 'Non-Commissioned Officers',
            'SOF' => 'Special Operation Forces',
            'TEU' => 'Technical & Engineering Units',
        ];
    }

    public function getTypeLabel()
    {
        return self::getTypeList()[$this->type] ?? $this->type;
    }

    public function getEligibilityLabel()
    {
        return self::getEligibilityList()[$this->eligibility] ?? $this->eligibility;
    }

}
