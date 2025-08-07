<?php

namespace app\controllers;

use app\models\AmtoNewApplicants;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

class AmtoNewController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $amto_new_applicants = AmtoNewApplicants::find()->all();
        return $this->render('index',[
            'amto_new_applicants' => $amto_new_applicants,
        ]);
    }

    public function actionCreate()
    {
        $users = User::findAll(['level' => 'PS2']);
        $ps2Users = ArrayHelper::map($users, 'id', 'name');

        $model = new AmtoNewApplicants();

        if ($model->load(Yii::$app->request->post())) {

            // Predefined values for level and scope
            $model->mtoe_status = 0; 

            // Handle file uploads
            $formal_instrument = UploadedFile::getInstance($model, 'formal_instrument');
            $sponsor_letter = UploadedFile::getInstance($model, 'sponsor_letter');
            $form_4 = UploadedFile::getInstance($model, 'form_4');
            $form_12 = UploadedFile::getInstance($model, 'form_12');

                $uploadDir = Yii::getAlias('@webroot') . '/uploads/amto-applicants/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                // Formal Instrument upload
                if ($formal_instrument) {
                    $filePath = 'uploads/amto-applicants/' . time() . '_' . $formal_instrument->baseName . '.' . $formal_instrument->extension;
    
                    if ($formal_instrument->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                        $model->formal_instrument = $filePath; 
                    }
                }

                // Sponsor Letter upload
                if ($sponsor_letter) {
                    $filePath = 'uploads/amto-applicants/' . time() . '_' . $sponsor_letter->baseName . '.' . $sponsor_letter->extension;
    
                    if ($sponsor_letter->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                        $model->sponsor_letter = $filePath; 
                    }
                }

                // Form 4 upload
                if ($form_4) {
                    $filePath = 'uploads/amto-applicants/' . time() . '_' . $form_4->baseName . '.' . $form_4->extension;
    
                    if ($form_4->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                        $model->form_4 = $filePath; 
                    }
                }

                if ($form_12) {
                    $filePath = 'uploads/amto-applicants/' . time() . '_' . $form_12->baseName . '.' . $form_12->extension;
    
                    if ($form_12->saveAs(Yii::getAlias('@webroot') . '/' . $filePath)) {
                        $model->form_12 = $filePath; 
                    }
                }

                // Save the model to the database
                if ($model->validate()) {
                    if ($model->save(false)) { // Skip validation since already validated
                        Yii::$app->session->setFlash('success', 'User created successfully.');
                        return $this->redirect(['index']);
                    } else {
                        Yii::error($model->errors); // Log validation errors
                    }
                }
        } else {
            Yii::error('Model validation failed.');
        }

        return $this->render('create', [
            'model' => $model,
            'ps2Users' => $ps2Users
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // List all file-related attributes you want to delete from server
        $fileAttributes = ['formal_instrument', 'sponsor_letter', 'form_4', 'form_12'];

        foreach ($fileAttributes as $attribute) {
            $filePath = Yii::getAlias('@webroot') . '/' . $model->$attribute;
            if (!empty($model->$attribute) && file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $model->delete();

        Yii::$app->session->setFlash('success', 'Applicant and uploaded files have been deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = AmtoNewApplicants::findOne($id)) !== null) {
            return $model;
        }

        throw new \yii\web\NotFoundHttpException('The requested record does not exist.');
    }


    public function actionUpdateDocument($type, $id)
    {

    $document_names = [
        'formal_instrument' => 'Formal Instrument',
        'sponsor_letter'    => 'Sponsor Letter',
        'form_4'           => 'Form 4',
        'form_12'           => 'Form 12',
    ];
    $document_name = $document_names[$type] ?? 'Cannot retrieve document name';

    // Find the applicant by the ID
    $applicant = AmtoNewApplicants::findOne($id);

        if ($applicant) {
            // If form is submitted
            if (Yii::$app->request->isPost) {
                // Get the uploaded file based on the passed 'type'
                $uploadedFile = UploadedFile::getInstance($applicant, $type);

                if ($uploadedFile) {
    
                    $filePath = 'uploads/amto-applicants/' . time() . '_' . $uploadedFile->baseName . '.' . $uploadedFile->extension;

                    // Save the file to the server
                    if ($uploadedFile->saveAs(Yii::getAlias('@webroot/' . $filePath))) {
                        // Update the corresponding field in the applicant record based on 'type'
                        $applicant->$type = '/' . $filePath;  // Storing the relative path

                        // Save the changes to the applicant record
                        if ($applicant->save()) {
                            Yii::$app->session->setFlash('success', ucfirst($type) . ' updated successfully.');
                            return $this->redirect(['index']);
                        } else {
                            Yii::$app->session->setFlash('error', 'Failed to update ' . $type);
                        }
                    }
                }
            }

            // Render the view for document update, passing the applicant and type
            return $this->render('update-document', [
                'applicant' => $applicant,
                'type' => $type,  
                'document_name' => $document_name,
            ]);
        } else {
            throw new \yii\web\NotFoundHttpException('The requested applicant does not exist.');
        }
    }

    public function actionMtoe() {
        return $this->render('mtoe');
    }

    
    public function actionCurriculum() {
        return $this->render('curriculum');
    }

    public function actionMtoeComplete() {
        return $this->render('mtoe-complete');
    }
    
    public function actionCurriculumComplete() {
        return $this->render('curriculum-complete');
    }

    public function actionCurriculumPs2Rework() {
        return $this->render('curriculum-ps2-rework');
    }

    public function actionCurriculumPs1Pending() {
        return $this->render('curriculum-ps1-pending');
    }

    public function actionApplicantPending() {
        return $this->render('applicant-pending');
    }
}