<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "checklist".
 *
 * @property int $id
 * @property int|null $application_id
 * @property int|null $checklist_status
 *
 * @property SamlApplications $application
 */
class Checklist extends \yii\db\ActiveRecord
{
    const STATUS_CLEAR = 0;
    const STATUS_PARTIAL = 1;
    const STATUS_COMPLETED = 2;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'checklist';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['application_id'], 'default', 'value' => null],
            [['checklist_status'], 'default', 'value' => 0],
            [['application_id', 'checklist_status'], 'integer'],
            [['application_id'], 'exist', 'skipOnError' => true, 'targetClass' => SamlApplications::class, 'targetAttribute' => ['application_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'application_id' => 'Application ID',
            'checklist_status' => 'Checklist Status',
        ];
    }

    /**
     * Gets query for [[Application]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApplication()
    {
        return $this->hasOne(SamlApplications::class, ['id' => 'application_id']);
    }
}
