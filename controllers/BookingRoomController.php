<?php

namespace app\controllers;

use app\models\RoomBooking;
use Yii;
use yii\web\NotFoundHttpException;

class BookingRoomController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $selectedDate = Yii::$app->request->get('start-date');

        if (!$selectedDate) {
            $selectedDate = date('Y-m-d');
        }

        $allBookings = RoomBooking::find()
            ->where(['DATE(booking_date)' => $selectedDate])
            ->all();

        // Split bookings by room
        $discussionBookings = [];
        $lobbyBookings = [];
        $meetingBookings = [];

        foreach ($allBookings as $booking) {
            $room = strtoupper($booking->room_name); // normalize

            if ($room === 'DISCUSSION ROOM') {
                $discussionBookings[] = $booking;
            } elseif ($room === 'LOBBY') {
                $lobbyBookings[] = $booking;
            } elseif ($room === 'MEETING ROOM') {
                $meetingBookings[] = $booking;
            }
        }

        return $this->render('index', [
            'selectedDate' => $selectedDate,
            'discussionBookings' => $discussionBookings,
            'lobbyBookings' => $lobbyBookings,
            'meetingBookings' => $meetingBookings,
        ]);
    }



    public function actionCreate()
    {
        $model = new RoomBooking();
    
        if ($model->load(Yii::$app->request->post())) {
            // Set booked_by to current user's ID
            $model->booked_by = Yii::$app->user->identity->id;
    
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Booking created successfully.');
                return $this->redirect(['index']);
            }
        }
    
        return $this->render('create', [
            'model' => $model,
        ]);
    }
    

    public function actionList() {
        $bookingList = RoomBooking::find()->all();
        return $this->render('list',[
            'bookingList' => $bookingList,
        ]);
    }

    public function actionIndexCopy() {
        return $this->render('index-copy');
    }

    public function actionUpdate($id)
    {
        $model = RoomBooking::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException("The requested booking does not exist.");
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Booking updated successfully.');
            return $this->redirect(['list']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = RoomBooking::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException("The requested booking does not exist.");
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Booking deleted successfully.');
        return $this->redirect(['list']);
    }
}
