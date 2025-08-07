<?php

namespace app\controllers;

use app\models\Signature;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class DigitalSignatureController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $signatures = Signature::find()->all();

        return $this->render('index', [
            'signatures' => $signatures
        ]);
    }

    public function actionCreate()
    {
        $model = new Signature();

        $users = User::find()->where(['is_signed' => 0])->all();

        $userList = ArrayHelper::map(
            $users,
            'id',
            /** @param User $user */
            function ($user) {
                return $user->rank . ' ' . $user->name;
            }
        );

        if ($model->load(Yii::$app->request->post())) {

            $uploadedFile = UploadedFile::getInstance($model, 'signature_blob');

            if ($uploadedFile) {
                $model->signature_blob = file_get_contents($uploadedFile->tempName);
            }

            if ($model->save(false)) {

                // Update is_signed = 1 in the user table
                $user = User::findOne($model->user_id);
                if ($user) {
                    $user->is_signed = 1;
                    $user->save(false); // Save without validation
                }

                Yii::$app->session->setFlash('success', 'Signature uploaded successfully.');
                return $this->redirect(['index']);
            }

            // If save fails
            Yii::$app->session->setFlash('error', 'Failed to upload signature.');
        }

        return $this->render('create', [
            'model' => $model,
            'userList' => $userList
        ]);
    }

    public function actionView($id)
    {

        if ($id === null) {
            throw new BadRequestHttpException('Missing required parameter: id.');
        }

        $signature = Signature::find()->where(['user_id' => $id])->one();

        if (!$signature) {
            throw new NotFoundHttpException('Signature not found.');
        }
        $user = $signature->user;

        return $this->render('view', [
            'user' => $user,
            'signature' => $signature
        ]);
    }


    public function actionDelete($id)
    {
        $model = Signature::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('The requested signature does not exist.');
        }
        $user = $model->user;

        if ($model->delete()) {

            if ($user && $user->is_signed == 1) {
                $user->is_signed = 0;
                $user->save(false);
            }

            Yii::$app->session->setFlash('success', 'Signature deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete the signature.');
        }

        return $this->redirect(['index']);
    }
}
