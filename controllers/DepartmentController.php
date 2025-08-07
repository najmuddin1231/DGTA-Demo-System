<?php

namespace app\controllers;

use app\models\Department;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class DepartmentController extends \yii\web\Controller
{
    public function actionIndex()
    {
       $departments = Department::find()->all();
       return $this->render('index',
        [
            'departments' => $departments,
        ]);
    }

    public function actionCreate() {
        $model = new Department();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'User created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionView($id) {

        if ($id === null) {
            throw new BadRequestHttpException('Missing required parameter: id.');
        }

        $department = Department::find()->where(['id' => $id])->one();

        if (!$department) {
            throw new NotFoundHttpException('Signature not found.');
        }

        return $this->render('view', [
            'department' => $department
        ]);
    }

    public function actionDelete($id)
    {
        $model = Department::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('The requested signature does not exist.');
        }
        
        if ($model->delete()) {

            Yii::$app->session->setFlash('success', 'Signature deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete the signature.');
        }

        return $this->redirect(['index']);
    }

}
