<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "saml_categories".
 *
 * @property int $id
 * @property int $application_id
 * @property string $category
 *
 * @property SamlApplications $application
 */
class SamlCategories extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'saml_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['application_id', 'category'], 'required'],
            [['application_id'], 'integer'],
            [['category'], 'string', 'max' => 255],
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
            'category' => 'Category',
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
