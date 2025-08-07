<?php

namespace app\controllers;

use Yii;

class AmtoAuditController extends \yii\web\Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionUpdate()
    {
        $part = Yii::$app->request->get('part', 1);
        return $this->render('update', ['part' => $part]);
    }
    
    public function actionView()
    {
        $part = Yii::$app->request->get('part', 1);
        return $this->render('view', ['part' => $part]);
    }

    public function actionNewFindings()
    {
        return $this->render('new-findings');
    }
    public function actionPart4Details()
    {
        $status = Yii::$app->request->get('status');

        return $this->render('part-4-details',
            ['status' => $status,]
        );
    }

}
