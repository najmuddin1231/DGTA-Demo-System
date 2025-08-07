<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "saml_evidence".
 *
 * @property int $id
 * @property int $application_id
 * @property string $type
 * @property string $file_path
 *
 * @property SamlApplications $application
 */
class SamlEvidence extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'saml_evidence';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['application_id', 'type', 'file_path'], 'required'],
            [['application_id'], 'integer'],
            [['type'], 'string', 'max' => 100],
            [['file_path'], 'string', 'max' => 255],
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
            'type' => 'Type',
            'file_path' => 'File Path',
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
