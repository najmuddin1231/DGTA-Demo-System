<?php

namespace app\controllers;

use app\models\Department;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class UserAccountController extends \yii\web\Controller
{
    public function actionIndex()
    {
       $users = User::find()->all();
       return $this->render('index',
        [
            'users' => $users,
        ]);
    }

    public function actionCreate() {
        $model = new User();
        $departments = ArrayHelper::map(Department::find()->all(), 'id', 'department_name');
    
        if ($model->load(Yii::$app->request->post())) {
            // Hash the password before saving
            $model->password_hash = Yii::$app->getSecurity()->generatePasswordHash($model->password_hash);
            
            // Generate auth_key
            $model->auth_key = Yii::$app->security->generateRandomString();
    
            // Set updated_at to 0
            $model->updated_at = 0;
    
            // Set default account_status
            $model->account_status = Yii::$app->request->post('User')['account_status'] ?? 0; // Default inactive = 0
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'User created successfully.');
                return $this->redirect(['index']);
            }
        }
    
        return $this->render('create', [
            'model' => $model,
            'departments' => $departments
        ]);
    }

    public function actionView($id) {

        if ($id === null) {
            throw new BadRequestHttpException('Missing required parameter: id.');
        }

        $user = User::find()->where(['id' => $id])->one();

        if (!$user) {
            throw new NotFoundHttpException('Signature not found.');
        }

        return $this->render('view', [
            'user' => $user
        ]);
    }
}
