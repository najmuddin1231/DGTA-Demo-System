<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Calendar;
use yii\web\NotFoundHttpException;


class ListPlanningController extends Controller
{
    public function actionIndex()
    {
        $events = Calendar::find()->all();
       return $this->render('index',
        [
            'events' => $events,
        ]);
    }

    protected function findModel($id){
        if (($model = Calendar::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}