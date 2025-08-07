<?php

namespace app\controllers;

use Yii;
use app\models\SamlApplications;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use app\models\BipktArchive;
use yii\web\UploadedFile;

class BipktArchiveController extends Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => BipktArchive::find(),
            'pagination' => [
                'pageSize' => 20, // you can change how many items per page
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionCreate()
    {
        $model = new BipktArchive();

        if ($model->load(Yii::$app->request->post())) {

            // Handle file upload
            $uploadedFile = UploadedFile::getInstance($model, 'file');
            if ($uploadedFile) {
                $uploadPath = Yii::getAlias('@webroot/uploads/bipkt_archive');

                // Create the folder if it doesn't exist
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0775, true);
                }

                $fileName = uniqid() . '_' . $uploadedFile->baseName . '.' . $uploadedFile->extension;
                $filePath = $uploadPath . '/' . $fileName;

                if ($uploadedFile->saveAs($filePath)) {
                    // Save relative path to DB
                    $model->file = 'uploads/bipkt_archive/' . $fileName;
                }
            }

            if ($model->save(false)) { // use save(false) because file is manually assigned
                Yii::$app->session->setFlash('success', 'Archive created successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create archive.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Save old file path in case user doesn't upload a new one
        $oldFile = $model->file;

        if ($model->load(Yii::$app->request->post())) {

            $uploadedFile = UploadedFile::getInstance($model, 'file');

            if ($uploadedFile) {
                $uploadPath = Yii::getAlias('@webroot/uploads/bipkt_archive');

                // Create directory if it doesn't exist
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0775, true);
                }

                // Delete old file if exists
                if (!empty($oldFile) && file_exists(Yii::getAlias('@webroot/' . $oldFile))) {
                    unlink(Yii::getAlias('@webroot/' . $oldFile));
                }

                $fileName = uniqid() . '_' . $uploadedFile->baseName . '.' . $uploadedFile->extension;
                $filePath = $uploadPath . '/' . $fileName;

                if ($uploadedFile->saveAs($filePath)) {
                    $model->file = 'uploads/bipkt_archive/' . $fileName;
                }
            } else {
                // If no new file uploaded, keep the old file
                $model->file = $oldFile;
            }

            if ($model->save(false)) { // no need validation again
                Yii::$app->session->setFlash('success', 'Archive updated successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update archive.');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Optional: if you want to delete the uploaded file from server
        if (!empty($model->file) && file_exists(Yii::getAlias('@webroot/' . $model->file))) {
            unlink(Yii::getAlias('@webroot/' . $model->file));
        }

        $model->delete();

        Yii::$app->session->setFlash('success', 'Archive deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = BipktArchive::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
