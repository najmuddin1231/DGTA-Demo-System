<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "room_booking".
 *
 * @property int $id
 * @property string $room_name
 * @property int $booked_by
 * @property string $booking_date
 * @property string $purpose
 * @property string $start_time
 * @property string $end_time
 * @property string $created_at
 *
 * @property User $bookedBy
 */
class RoomBooking extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'room_booking';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['room_name', 'booked_by', 'booking_date', 'purpose', 'start_time', 'end_time'], 'required'],
            [['booked_by'], 'integer'],
            [['booking_date', 'start_time', 'end_time', 'created_at'], 'safe'],
            [['room_name'], 'string', 'max' => 100],
            [['purpose'], 'string', 'max' => 255],
            [['booked_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['booked_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'room_name' => 'Room Name',
            'booked_by' => 'Booked By',
            'booking_date' => 'Booking Date',
            'purpose' => 'Purpose',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[BookedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'booked_by']);
    }
}
