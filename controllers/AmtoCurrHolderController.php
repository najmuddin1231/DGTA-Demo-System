<?php

namespace app\controllers;

use app\models\AmtoCurrHolders;
use app\models\AmtoNewApplicants;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class AmtoCurrHolderController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $current_holders = AmtoCurrHolders::find()->all();
        return $this->render('index',[
            'current_holders' => $current_holders
        ]);
    }

    public function actionCreate()
    {
        $model = new AmtoCurrHolders();
    
        if ($model->load(Yii::$app->request->post())) {
    
            // Create directory if not exists
            $uploadPath = Yii::getAlias('@webroot/TAQR/current_holder');
            if (!is_dir($uploadPath)) {
                FileHelper::createDirectory($uploadPath, 0775, true);
            }
    
            // Handle MTOE file
            $mtoeFile = UploadedFile::getInstance($model, 'mtoe_attachment');
            if ($mtoeFile) {
                $mtoeFileName = 'mtoe_' . time() . '.' . $mtoeFile->extension;
                $mtoeFilePath = $uploadPath . '/' . $mtoeFileName;
                if ($mtoeFile->saveAs($mtoeFilePath)) {
                    // Save relative path to DB
                    $model->mtoe_attachment = 'TAQR/current_holder/' . $mtoeFileName;
                }
            }
    
            // Handle Curriculum file
            $curriculumFile = UploadedFile::getInstance($model, 'curriculum_attachment');
            if ($curriculumFile) {
                $curriculumFileName = 'curriculum_' . time() . '.' . $curriculumFile->extension;
                $curriculumFilePath = $uploadPath . '/' . $curriculumFileName;
                if ($curriculumFile->saveAs($curriculumFilePath)) {
                    // Save relative path to DB
                    $model->curriculum_attachment = 'TAQR/current_holder/' . $curriculumFileName;
                }
            }
    
            if ($model->save(false)) { // Skip validation if already validated
                Yii::$app->session->setFlash('Success', 'New data successfully added');
                return $this->redirect(['index']);
            }
        }
    
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = AmtoCurrHolders::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('The requested record does not exist.');
        }

        if ($model->load(Yii::$app->request->post())) {

            $uploadPath = Yii::getAlias('@webroot/TAQR/current_holder');
            if (!is_dir($uploadPath)) {
                FileHelper::createDirectory($uploadPath, 0775, true);
            }

            // Save old file paths first
            $oldMtoeAttachment = $model->mtoe_attachment;
            $oldCurriculumAttachment = $model->curriculum_attachment;

            // Handle MTOE file
            $mtoeFile = UploadedFile::getInstance($model, 'mtoe_attachment');
            if ($mtoeFile) {
                $mtoeFileName = 'mtoe_' . time() . '_' . uniqid() . '.' . $mtoeFile->extension;
                $mtoeFilePath = $uploadPath . '/' . $mtoeFileName;
                if ($mtoeFile->saveAs($mtoeFilePath)) {
                    $model->mtoe_attachment = 'TAQR/current_holder/' . $mtoeFileName;
                }
            } else {
                $model->mtoe_attachment = $oldMtoeAttachment; // keep old
            }

            // Handle Curriculum file
            $curriculumFile = UploadedFile::getInstance($model, 'curriculum_attachment');
            if ($curriculumFile) {
                $curriculumFileName = 'curriculum_' . time() . '_' . uniqid() . '.' . $curriculumFile->extension;
                $curriculumFilePath = $uploadPath . '/' . $curriculumFileName;
                if ($curriculumFile->saveAs($curriculumFilePath)) {
                    $model->curriculum_attachment = 'TAQR/current_holder/' . $curriculumFileName;
                }
            } else {
                $model->curriculum_attachment = $oldCurriculumAttachment; // keep old
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('Success', 'Record successfully updated');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    public function actionMtoeComplete() {
        return $this->render('mtoe-complete');
    }

    public function actionCurriculumComplete() {
        return $this->render('curriculum-complete');
    }

    public function actionExpand() {
        $model = new AmtoNewApplicants;
    
        // Get all org_name values using ActiveRecord (including duplicates)
        $orgList = AmtoCurrHolders::find()
            ->select(['org_name'])
            ->where(['not', ['org_name' => null]]) // Optional: exclude NULL
            ->orderBy(['org_name' => SORT_ASC])
            ->asArray()
            ->all();
    
        // Convert to array format ['org_name' => 'org_name']
        $orgDropDown = \yii\helpers\ArrayHelper::map($orgList, 'org_name', 'org_name');
    
        return $this->render('expand', [
            'model' => $model,
            'orgList' => $orgDropDown,
        ]);
    }
    
}
