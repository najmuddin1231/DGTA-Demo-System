<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Buletin;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class BuletinController extends Controller
{

    public function actionIndex()
    {
       $buletins = Buletin::find()->all();
       return $this->render('index',
        [
            'buletins' => $buletins,
        ]);
    }

    public function actionView($id)
    {
        $model = Buletin::findOne($id);
    
        if ($model === null) {
            throw new NotFoundHttpException('The requested buletin does not exist.');
        }
    
        return $this->render('view', [
            'model' => $model,
        ]);
    }
    public function actionCreate()
    {
        $model = new Buletin();
    
        if (Yii::$app->request->isPost) {
    
            if ($model->load(Yii::$app->request->post())) {
    
                $model->user_id = Yii::$app->user->identity->id;

                $model->created_at = date('Y-m-d');
    
                $uploadedFile = UploadedFile::getInstance($model, 'file_attachment');
    
                if ($uploadedFile) {
                    $uploadDir = Yii::getAlias('@webroot/uploads');
    

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }
    
                    $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $uploadedFile->baseName);
                    $fullFilePath = $uploadDir . '/' . $safeFileName . '.' . $uploadedFile->extension;
    
                    if ($uploadedFile->saveAs($fullFilePath)) {

                        $model->file_attachment = 'uploads/' . $safeFileName . '.' . $uploadedFile->extension;
                    } else {
                        Yii::$app->session->setFlash('error', 'Failed to upload file.');
                        return $this->render('create', ['model' => $model]);
                    }
                }
    
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Buletin successfully created!');
                    return $this->redirect(['view', 'id' => $model->buletin_id]);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save buletin.');
                }
            }
        }
    
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = Buletin::findOne($id);
    
        if (!$model) {
            throw new NotFoundHttpException('Buletin not found.');
        }
    
        if ($model->load(Yii::$app->request->post())) {
            // handle file upload (optional)
            if ($model->save(false)) {
                return $this->redirect(['view', 'id' => $model->buletin_id]);
            }
        }
    
        return $this->render('update', [
            'model' => $model,
        ]);
    }
    
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
    
        if ($model->file_attachment && file_exists($model->file_attachment)) {
            unlink($model->file_attachment); 
        }
    
        $model->delete();
    
        Yii::$app->session->setFlash('success', 'Buletin has been deleted.');
    
        return $this->redirect(['index']);
    }
    
    protected function findModel($id){
        if (($model = Buletin::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

}  

