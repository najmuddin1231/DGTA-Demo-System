<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\base\DynamicModel;

class GenerateController extends Controller
{
    public function actionIndex()
    {
        // Create a dynamic model with password field
        $model = new DynamicModel(['password']);
        $passwordHash = null;
        $authKey = null;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Generate hashed password
            $passwordHash = Yii::$app->security->generatePasswordHash($model->password);
            
            // Generate auth key
            $authKey = Yii::$app->security->generateRandomString();
        }

        return $this->render('index', [
            'model' => $model,
            'passwordHash' => $passwordHash,
            'authKey' => $authKey,
        ]);
    }
}