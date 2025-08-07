<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "amto_new_applicants".
 *
 * @property int $id
 * @property string $org_name
 * @property string $org_type
 * @property string|null $formal_instrument
 * @property string|null $sponsor_letter
 * @property string $form_4
 * @property string $form_12
 * @property int $mtoe_status
 * @property int $curriculum_status
 * @property string $level
 * @property string $scope
 * @property int $curriculum_ps2
 * @property int $mtoe_ps2
 *
 * @property User $curriculumPs2
 * @property User $mtoePs2
 */
class AmtoNewApplicants extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'amto_new_applicants';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['formal_instrument', 'sponsor_letter'], 'default', 'value' => null],
            [['org_name', 'org_type', 'mtoe_status', 'curriculum_status', 'level', 'scope', 'curriculum_ps2', 'mtoe_ps2'], 'required'],
            [['mtoe_status', 'curriculum_status', 'curriculum_ps2', 'mtoe_ps2'], 'integer'],
            [['org_name', 'org_type', 'level', 'scope'], 'string', 'max' => 50],
            [['formal_instrument', 'sponsor_letter', 'form_4', 'form_12'], 'string', 'max' => 255],
            [['curriculum_ps2'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['curriculum_ps2' => 'id']],
            [['mtoe_ps2'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['mtoe_ps2' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'org_name' => 'Org Name',
            'org_type' => 'Org Type',
            'formal_instrument' => 'Formal Instrument',
            'sponsor_letter' => 'Sponsor Letter',
            'form_4' => 'Form 4',
            'form_12' => 'Form 12',
            'mtoe_status' => 'Mtoe Status',
            'curriculum_status' => 'Curriculum Status',
            'level' => 'Level',
            'scope' => 'Scope',
            'curriculum_ps2' => 'Curriculum Ps2',
            'mtoe_ps2' => 'Mtoe Ps2',
        ];
    }

    /**
     * Gets query for [[CurriculumPs2]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurriculumPs2()
    {
        return $this->hasOne(User::class, ['id' => 'curriculum_ps2']);
    }

    /**
     * Gets query for [[MtoePs2]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMtoePs2()
    {
        return $this->hasOne(User::class, ['id' => 'mtoe_ps2']);
    }

}
