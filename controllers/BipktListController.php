<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\BipktList;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;

class BipktListController extends Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => BipktList::find(),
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
        $model = new BipktList();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            foreach (['pbh_mom', 'kese_mom','lae_cert_doc'] as $field) {
                $uploaded = UploadedFile::getInstance($model, $field);
                if ($uploaded) {
                    $uploadDir = Yii::getAlias('@webroot/uploads');
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $uploaded->baseName);
                    $filePath = $uploadDir . '/' . $safeFileName . '.' . $uploaded->extension;

                    if ($uploaded->saveAs($filePath)) {
                        $model->$field = 'uploads/' . $safeFileName . '.' . $uploaded->extension;
                    }
                }
            }

            // 🔥 Save again after assigning file paths
            $model->save(false);

            return $this->redirect('index');
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Store old file paths
        $oldFiles = [
            'pbh_mom' => $model->pbh_mom,
            'kese_mom' => $model->kese_mom,
        ];

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            foreach (['pbh_mom', 'kese_mom','lae_cert_doc'] as $field) {
                $uploaded = UploadedFile::getInstance($model, $field);

                if ($uploaded) {
                    // 🧹 Delete old file if exists
                    if (!empty($oldFiles[$field]) && file_exists(Yii::getAlias('@webroot/' . $oldFiles[$field]))) {
                        unlink(Yii::getAlias('@webroot/' . $oldFiles[$field]));
                    }

                    // 📂 Save new file
                    $uploadDir = Yii::getAlias('@webroot/uploads');
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $uploaded->baseName);
                    $filePath = $uploadDir . '/' . $safeFileName . '.' . $uploaded->extension;

                    if ($uploaded->saveAs($filePath)) {
                        $model->$field = 'uploads/' . $safeFileName . '.' . $uploaded->extension;
                    }
                } else {
                    // No new upload -> keep the old file path
                    $model->$field = $oldFiles[$field];
                }
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Record updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // 🧹 Delete associated files if they exist
        foreach (['pbh_mom', 'kese_mom'] as $field) {
            if (!empty($model->$field) && file_exists(Yii::getAlias('@webroot/' . $model->$field))) {
                unlink(Yii::getAlias('@webroot/' . $model->$field));
            }
        }

        // 🗑️ Delete the database record
        $model->delete();

        Yii::$app->session->setFlash('success', 'Record deleted successfully.');

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = BipktList::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
