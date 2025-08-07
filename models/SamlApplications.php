<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "saml_applications".
 *
 * @property int $id
 * @property string $application_type
 * @property string $org_name
 * @property string $name
 * @property string|null $siri_lesen
 * @property string|null $form_19a
 * @property string|null $form_19b
 * @property string|null $form_19c
 * @property string|null $form_19d
 * @property string|null $form_19e
 * @property int|null $checklist_status
 * @property int|null $status
 * @property string|null $siri_lesen_file
 * @property string|null $siri_bosta_saml
 * @property string|null $siri_bosta_saml_file
 *
 * @property SamlCategories[] $samlCategories
 * @property SamlEvidence[] $samlEvidences
 * @property SamlTypeRating[] $samlTypeRatings
 * @property Checklist $checklist
 */
class SamlApplications extends \yii\db\ActiveRecord
{
    public $categories;

    /**
     * ENUM field values
     */
    const APPLICATION_TYPE_NEW = 'new';
    const APPLICATION_TYPE_CURRENT = 'current';
    const APPLICATION_TYPE_APPROVAL = 'approval';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'saml_applications';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['siri_lesen', 'form_19a', 'form_19b', 'form_19c', 'form_19d', 'form_19e', 'siri_lesen_file', 'siri_bosta_saml', 'siri_bosta_saml_file'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 0],
            [['application_type', 'org_name', 'name'], 'required'],
            [['application_type'], 'string'],
            [['checklist_status', 'status'], 'integer'],
            [['org_name', 'name', 'siri_lesen', 'siri_bosta_saml'], 'string', 'max' => 255],
            [['form_19a', 'form_19b', 'form_19c', 'form_19d', 'form_19e', 'siri_lesen_file', 'siri_bosta_saml_file'], 'file', 'extensions' => 'pdf, doc, docx, jpg, png', 'skipOnEmpty' => true],
            ['application_type', 'in', 'range' => array_keys(self::optsApplicationType())],
            [['siri_lesen'], 'safe', 'when' => function ($model) {
                return $model->application_type === 'current';
            }, 'whenClient' => "function (attribute, value) {
                return $('#samlapplications-application_type').val() === 'current';
            }"],
            [['siri_lesen'], 'safe'], // allow assignment even if not required
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'application_type' => 'Application Type',
            'org_name' => 'Org Name',
            'name' => 'Name',
            'siri_lesen' => 'Siri Lesen',
            'form_19a' => 'Form 19a',
            'form_19b' => 'Form 19b',
            'form_19c' => 'Form 19c',
            'form_19d' => 'Form 19d',
            'form_19e' => 'Form 19e',
            'checklist_status' => 'Checklist Status',
            'status' => 'Status',
            'siri_lesen_file' => 'Siri Lesen File',
            'siri_bosta_saml' => 'Siri Bosta Saml',
            'siri_bosta_saml_file' => 'Siri Bosta Saml File',
        ];
    }

    /**
     * Gets query for [[SamlCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSamlCategories()
    {
        return $this->hasMany(SamlCategories::class, ['application_id' => 'id']);
    }

    /**
     * Gets query for [[SamlEvidences]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSamlEvidences()
    {
        return $this->hasMany(SamlEvidence::class, ['application_id' => 'id']);
    }

    /**
     * Gets query for [[SamlTypeRatings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSamlTypeRatings()
    {
        return $this->hasMany(SamlTypeRating::class, ['application_id' => 'id']);
    }

    /**
     * Gets the single Checklist record for this application.
     * @return \yii\db\ActiveQuery
     */
    public function getChecklist()
    {
        return $this->hasOne(Checklist::class, [
            'application_id' => 'id',
        ]);
    }


    /**
     * column application_type ENUM value labels
     * @return string[]
     */
    public static function optsApplicationType()
    {
        return [
            self::APPLICATION_TYPE_NEW => 'new',
            self::APPLICATION_TYPE_CURRENT => 'current',
            self::APPLICATION_TYPE_APPROVAL => 'approval',
        ];
    }

    /**
     * @return string
     */
    public function displayApplicationType()
    {
        return self::optsApplicationType()[$this->application_type];
    }

    /**
     * @return bool
     */
    public function isApplicationTypeNew()
    {
        return $this->application_type === self::APPLICATION_TYPE_NEW;
    }

    public function setApplicationTypeToNew()
    {
        $this->application_type = self::APPLICATION_TYPE_NEW;
    }

    /**
     * @return bool
     */
    public function isApplicationTypeCurrent()
    {
        return $this->application_type === self::APPLICATION_TYPE_CURRENT;
    }

    public function setApplicationTypeToCurrent()
    {
        $this->application_type = self::APPLICATION_TYPE_CURRENT;
    }

    public function isApplicationTypeApproval()
    {
        return $this->application_type === self::APPLICATION_TYPE_APPROVAL;
    }

    public function setApplicationTypeToApproval()
    {
        $this->application_type = self::APPLICATION_TYPE_APPROVAL;
    }
}
