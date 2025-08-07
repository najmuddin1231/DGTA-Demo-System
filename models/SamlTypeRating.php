<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "saml_type_rating".
 *
 * @property int $id
 * @property int $application_id
 * @property string $type_rating
 *
 * @property SamlApplications $application
 */
class SamlTypeRating extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'saml_type_rating';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['application_id', 'type_rating'], 'required'],
            [['application_id'], 'integer'],
            [['type_rating'], 'string', 'max' => 100],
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
            'type_rating' => 'Type Rating',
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
