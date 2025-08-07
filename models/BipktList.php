<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bipkt_list".
 *
 * @property int $id
 * @property string|null $organization
 * @property string|null $name
 * @property string|null $lae_cert_no
 * @property string $lae_cert_doc
 * @property string|null $effective_date
 * @property string|null $pbh_mom
 * @property string|null $pbh_ns_lsta
 * @property string|null $kese_mom
 * @property string|null $kese_ns_lsta
 */
class BipktList extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bipkt_list';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lae_cert_doc'], 'required'],
            [['effective_date'], 'safe'],
            [['organization', 'name', 'lae_cert_doc', 'pbh_mom', 'kese_mom', 'kese_ns_lsta'], 'string', 'max' => 255],
            [['lae_cert_no', 'pbh_ns_lsta'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'organization' => 'Organization',
            'name' => 'Name',
            'lae_cert_no' => 'Lae Cert No',
            'lae_cert_doc' => 'Lae Cert Doc',
            'effective_date' => 'Effective Date',
            'pbh_mom' => 'Pbh Mom',
            'pbh_ns_lsta' => 'Pbh Ns Lsta',
            'kese_mom' => 'Kese Mom',
            'kese_ns_lsta' => 'Kese Ns Lsta',
        ];
    }
}
