<?php

namespace app\controllers;

class MaintenanceController extends \yii\web\Controller
{
    public function actionIndexAaer()
    {
        return $this->render('index-aaer');
    }

    public function actionIndexAamr()
    {
        return $this->render('index-aamr');
    }

    public function actionIndexSss()
    {
        return $this->render('index-sss');
    }
}
