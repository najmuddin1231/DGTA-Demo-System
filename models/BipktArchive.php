<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bipkt_archive".
 *
 * @property int $id
 * @property string|null $type
 * @property string|null $file_name
 * @property string|null $file
 */
class BipktArchive extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bipkt_archive';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'file_name', 'file'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'file_name' => 'File Name',
            'file' => 'File',
        ];
    }
}
