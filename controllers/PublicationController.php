<?php

namespace app\controllers;

use app\models\Department;
use app\models\Publication;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class PublicationController extends \yii\web\Controller
{
    public function actionIndex($type, $department)
    {
        $publications = Publication::find()
            ->joinWith('department') // Join with the Department relation
            ->where(['publication.type' => $type, 'department.code' => $department]) // Filter by department code
            ->all();

        return $this->render('index', [
            'publications' => $publications,
            'type' => $type,
        ]);
    }

    public function actionCreate() {
        $model = new Publication();
        
        $departmentList = ArrayHelper::map(Department::find()->all(), 'id', 'code');

        $typeList = [
            'Manual' => 'Manual',
            'Form' => 'Form',
        ];
        
        if ($model->load(Yii::$app->request->post())) {
        
            $uploadedFile = UploadedFile::getInstance($model, 'document');
            if ($uploadedFile) {
                $filePath = 'uploads/publication/' . time() . '_' . $uploadedFile->baseName . '.' . $uploadedFile->extension;
    
                if ($uploadedFile->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                    $model->document = $filePath; 
                }
            }
    
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Publication created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::error($model->errors); // Log any validation errors
            }
        }
    
        return $this->render('create', [
            'model' => $model,
            'departmentList' => $departmentList,
            'typeList' => $typeList,
        ]);
    }

    public function actionView($id) {

        if ($id === null) {
            throw new BadRequestHttpException('Missing required parameter: id.');
        }

        $publication = Publication::find()->where(['id' => $id])->one();

        if (!$publication) {
            throw new NotFoundHttpException('Document not found.');
        }

        return $this->render('view', [
            'publication' => $publication
        ]);
    }

    public function actionDelete($id)
    {
        $model = Publication::findOne($id);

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
    public function actionUpdate($id)
    {
        $model = Publication::findOne($id);
        $existingDocument = $model->document; // Store existing file
    
        if (!$model) {
            throw new NotFoundHttpException('The requested publication does not exist.');
        }
    
        $departmentList = ArrayHelper::map(Department::find()->all(), 'id', 'code');
        $typeList = [
            'Manual' => 'Manual',
            'Form' => 'Form',
        ];
    
        if ($model->load(Yii::$app->request->post())) {
            $uploadedFile = UploadedFile::getInstance($model, 'document');
    
            if ($uploadedFile) {
                // Upload new file
                $filePath = 'uploads/publication/' . time() . '_' . $uploadedFile->baseName . '.' . $uploadedFile->extension;
                if ($uploadedFile->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                    $model->document = $filePath; // Save new file path
                }
            } else {
                // No new file uploaded, keep the existing one
                $model->document = $existingDocument;
            }
    
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Publication updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
    
        return $this->render('update', [
            'model' => $model,
            'departmentList' => $departmentList,
            'typeList' => $typeList,
        ]);
    }
    
}
