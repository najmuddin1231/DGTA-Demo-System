<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "amto_curr_holders".
 *
 * @property int $id
 * @property string $org_name
 * @property string $org_type
 * @property string $level
 * @property string $scope
 * @property string $cer_no
 * @property string $cert_series_no
 * @property string|null $date_approval
 * @property string|null $date_due
 * @property string $mtoe_attachment
 * @property string $curriculum_attachment
 * @property string $remark
 */
class AmtoCurrHolders extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'amto_curr_holders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_approval', 'date_due'], 'default', 'value' => null],
            [['org_name', 'org_type'], 'required'],
            [['level', 'scope'], 'string'],
            [['date_approval', 'date_due'], 'safe'],
            [['org_name', 'org_type'], 'string', 'max' => 50],
            [['cer_no', 'mtoe_attachment', 'curriculum_attachment', 'remark'], 'string', 'max' => 255],
            [['cert_series_no'], 'string', 'max' => 25],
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
            'level' => 'Level',
            'scope' => 'Scope',
            'cer_no' => 'Cer No',
            'cert_series_no' => 'Cert Series No',
            'date_approval' => 'Date Approval',
            'date_due' => 'Date Due',
            'mtoe_attachment' => 'Mtoe Attachment',
            'curriculum_attachment' => 'Curriculum Attachment',
            'remark' => 'Remark',
        ];
    }

}
