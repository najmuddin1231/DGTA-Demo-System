<?php

namespace app\controllers;

use Yii;
use app\models\Checklist;
use app\models\SamlApplications;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class SamlApplicationsController extends Controller
{
    /**
     * Lists all SamlApplications of type 'new'
     */
    public function actionIndexSna()
    {
        // build the query (with checklist eager-loaded)
        $query = SamlApplications::find()
            ->where(['application_type' => 'new'])
            ->with('checklist');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('index-sna', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all SamlApplications of type 'current'
     */
    public function actionIndexSch()
    {
        $query = SamlApplications::find()
            ->where(['application_type' => 'current'])
            ->with('checklist');    // ← eager-load checklist

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('index-sch', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreateSna()
    {
        $model = new SamlApplications();
        $model->application_type = 'new';

        $check = new Checklist();
        // you can set defaults if you like:
        $check->checklist_status = Checklist::STATUS_CLEAR;

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {

            // 🔽 File upload handling
            foreach (['form_19a', 'form_19b', 'form_19c', 'form_19d', 'form_19e'] as $field) {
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

            if ($model->save(false)) {

                // ✅ Save categories
                $selectedCategories = Yii::$app->request->post('category', []);
                foreach ($selectedCategories as $categoryValue) {
                    if (!empty($categoryValue)) {
                        $cat = new \app\models\SamlCategories();
                        $cat->application_id = $model->id;
                        $cat->category = $categoryValue;
                        $cat->save(false);
                    }
                }

                $typeRatingFiles = UploadedFile::getInstancesByName('type_rating');

                foreach ($typeRatingFiles as $file) {
                    if ($file) {
                        $uploadDir = Yii::getAlias('@webroot/uploads/type_ratings');
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0775, true);
                        }

                        $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->baseName) . '.' . $file->extension;
                        $filePath = $uploadDir . '/' . $safeFileName;

                        if ($file->saveAs($filePath)) {
                            $tr = new \app\models\SamlTypeRating();
                            $tr->application_id = $model->id;
                            $tr->type_rating = 'uploads/type_ratings/' . $safeFileName;
                            $tr->save(false);
                        }
                    }
                }

                // ✅ Save evidence files by type
                $this->saveEvidenceGroup($model->id, 'evidence_basic', 'b_t');
                $this->saveEvidenceGroup($model->id, 'evidence_type_training', 't_t');
                $this->saveEvidenceGroup($model->id, 'evidence_experience', 'e_t');

                // auto‐create the real checklist row
                $check->application_id   = $model->id;
                $check->save(false);

                Yii::$app->session->setFlash('success', 'New application submitted.');
                return $this->redirect(['index-sna']);
            }
        }

        return $this->render('create-sna', [
            'model' => $model,
            'check' => $check,   // ← now defined!
        ]);
    }

    public function actionCreateSch()
    {
        $model = new SamlApplications();
        $model->application_type = 'current';

        $check = new Checklist([
            'checklist_status' => Checklist::STATUS_CLEAR,
        ]);

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {

            foreach (['form_19a', 'form_19b', 'form_19c', 'form_19d', 'form_19e', 'evidence', 'siri_lesen_file'] as $field) {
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

            if ($model->save(false)) {

                // ✅ Save categories
                $selectedCategories = Yii::$app->request->post('category', []);
                foreach ($selectedCategories as $categoryValue) {
                    if (!empty($categoryValue)) {
                        $cat = new \app\models\SamlCategories();
                        $cat->application_id = $model->id;
                        $cat->category = $categoryValue;
                        $cat->save(false);
                    }
                }

                $typeRatingFiles = UploadedFile::getInstancesByName('type_rating');

                foreach ($typeRatingFiles as $file) {
                    if ($file) {
                        $uploadDir = Yii::getAlias('@webroot/uploads/type_ratings');
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0775, true);
                        }

                        $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->baseName) . '.' . $file->extension;
                        $filePath = $uploadDir . '/' . $safeFileName;

                        if ($file->saveAs($filePath)) {
                            $tr = new \app\models\SamlTypeRating();
                            $tr->application_id = $model->id;
                            $tr->type_rating = 'uploads/type_ratings/' . $safeFileName;
                            $tr->save(false);
                        }
                    }
                }

                // ✅ Save evidence files by type
                $this->saveEvidenceGroup($model->id, 'evidence_basic', 'b_t');
                $this->saveEvidenceGroup($model->id, 'evidence_type_training', 't_t');
                $this->saveEvidenceGroup($model->id, 'evidence_experience', 'e_t');

                $check->application_id = $model->id;
                $check->save(false);

                Yii::$app->session->setFlash('success', 'Current holder application submitted.');
                return $this->redirect(['index-sch']);
            }
        }

        return $this->render('create-sch', [
            'model' => $model,
            'check' => $check,    // ← pass it into the form
        ]);
    }

    /**
     * Updates an existing SamlApplications model.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldApplicationType = $model->application_type; // 🛠 Save the old type before loading form

        if ($oldApplicationType === 'current') {
            $type = 'sch';
        } elseif ($oldApplicationType === 'approval') {
            $type = 'approval';
        } else {
            $type = 'sna'; // default is new
        }

        // Store old file paths in case user doesn't upload new files
        $oldFiles = [
            'form_19a' => $model->form_19a,
            'form_19b' => $model->form_19b,
            'form_19c' => $model->form_19c,
            'form_19d' => $model->form_19d,
            'form_19e' => $model->form_19e,
            'siri_lesen_file' => $model->siri_lesen_file,
            'siri_bosta_saml_file' => $model->siri_bosta_saml_file
        ];

        $check = Checklist::findOne(['application_id' => $model->id]);
        if (!$check) {
            $check = new Checklist([
                'application_id'   => $model->id,
                'checklist_status' => Checklist::STATUS_CLEAR,
            ]);
        }

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            // File upload logic
            foreach (['form_19a', 'form_19b', 'form_19c', 'form_19d', 'form_19e', 'siri_lesen_file', 'siri_bosta_saml_file'] as $field) {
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
                } else {
                    // Keep existing file path if no new upload
                    $model->$field = $oldFiles[$field];
                }
            }

            if ($check->load(Yii::$app->request->post()) && $check->save(false)) {

                // ② **Save the application itself**, including the new application_type
                if (!$model->save(false)) {
                    Yii::$app->session->setFlash('error', 'Failed to save application.');
                    // re‐render so user can correct
                    return $this->render("update-{$type}", [
                        'model' => $model,
                        'check' => $check,
                    ]);
                }

                // ③ Now save your checklist_status
                if ($check->load(Yii::$app->request->post())) {
                    $check->save(false);
                }

                $submitted = array_filter(Yii::$app->request->post('category', []));
                $current = array_map(fn($c) => $c->category, $model->samlCategories);

                sort($submitted);
                sort($current);

                if ($submitted !== $current) {
                    foreach ($model->samlCategories as $old) {
                        $old->delete();
                    }
                    foreach ($submitted as $val) {
                        $cat = new \app\models\SamlCategories();
                        $cat->application_id = $model->id;
                        $cat->category = $val;
                        $cat->save(false);
                    }
                }

                // ✅ Handle type_rating[]
                $typeRatingFiles = UploadedFile::getInstancesByName('type_rating');

                if (!empty($typeRatingFiles)) {
                    // 🧹 Remove old records if new files uploaded
                    foreach ($model->samlTypeRatings as $oldRating) {
                        $oldRating->delete();
                    }

                    // 📥 Save new files
                    foreach ($typeRatingFiles as $file) {
                        if ($file) {
                            $uploadDir = Yii::getAlias('@webroot/uploads/type_ratings');
                            if (!is_dir($uploadDir)) {
                                mkdir($uploadDir, 0775, true);
                            }

                            $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->baseName) . '.' . $file->extension;
                            $filePath = $uploadDir . '/' . $safeFileName;

                            if ($file->saveAs($filePath)) {
                                $tr = new \app\models\SamlTypeRating();
                                $tr->application_id = $model->id;
                                $tr->type_rating = 'uploads/type_ratings/' . $safeFileName;
                                $tr->save(false);
                            }
                        }
                    }
                } else {
                    // Keep existing files if no new ones uploaded
                }

                // ✅ ✅ Add this block for evidence uploads
                $basicFiles = UploadedFile::getInstancesByName('evidence_basic');
                if (!empty($basicFiles)) {
                    \app\models\SamlEvidence::deleteAll(['application_id' => $model->id, 'type' => 'b_t']);
                    $this->saveEvidenceGroup($model->id, 'evidence_basic', 'b_t');
                }

                $typeFiles = UploadedFile::getInstancesByName('evidence_type_training');
                if (!empty($typeFiles)) {
                    \app\models\SamlEvidence::deleteAll(['application_id' => $model->id, 'type' => 't_t']);
                    $this->saveEvidenceGroup($model->id, 'evidence_type_training', 't_t');
                }

                $experienceFiles = UploadedFile::getInstancesByName('evidence_experience');
                if (!empty($experienceFiles)) {
                    \app\models\SamlEvidence::deleteAll(['application_id' => $model->id, 'type' => 'e_t']);
                    $this->saveEvidenceGroup($model->id, 'evidence_experience', 'e_t');
                }

                switch ($model->application_type) {
                    case 'current':
                        $redirect = 'index-sch';
                        break;
                    case 'approval':
                        $redirect = 'index-approval';
                        break;
                    default:
                        $redirect = 'index-sna';
                }

                Yii::$app->session->setFlash('success', 'Application updated successfully.');
                return $this->redirect(['index-' . $type]);
            }
        }

        return $this->render('update-' . $type, [
            'model' => $model,
            'check' => $check,
        ]);
    }

    /**
     * Deletes an existing SamlApplications model.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->application_type === 'current') {
            $type = 'sch';
        } elseif ($model->application_type === 'approval') {
            $type = 'approval';
        } else {
            $type = 'sna';
        }
        $model->delete();

        Yii::$app->session->setFlash('success', 'Application deleted.');
        return $this->redirect(['index-' . $type]);
    }

    /**
     * Finds the SamlApplications model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = SamlApplications::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested application does not exist.');
    }

    private function saveEvidenceGroup($applicationId, $inputName, $type)
    {
        $uploadDir = Yii::getAlias('@webroot/uploads/evidence');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $files = UploadedFile::getInstancesByName($inputName);
        foreach ($files as $file) {
            $safeFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->baseName) . '.' . $file->extension;
            $filePath = $uploadDir . '/' . $safeFileName;
            if ($file->saveAs($filePath)) {
                $evidence = new \app\models\SamlEvidence();
                $evidence->application_id = $applicationId;
                $evidence->type = $type;
                $evidence->file_path = 'uploads/evidence/' . $safeFileName;
                $evidence->save(false);
            }
        }
    }

    /**
     * Renders the appropriate checklist form (clear/partial/completed).
     */
    public function actionChecklist($id)
    {
        $app   = $this->findModel($id);
        $check = $app->checklist;
        if (!$check) {
            throw new NotFoundHttpException("Checklist not found for application #{$id}");
        }

        switch ($check->checklist_status) {
            case Checklist::STATUS_CLEAR:
                $view = 'checklist-clear';
                break;
            case Checklist::STATUS_PARTIAL:
                $view = 'checklist-partial';
                break;
            case Checklist::STATUS_COMPLETED:
                $view = 'checklist-completed';
                break;
            default:
                throw new NotFoundHttpException('Invalid checklist status.');
        }

        return $this->render($view, [
            'app'   => $app,
            'check' => $check,
        ]);
    }

    /**
     * Advances checklist_status (0→1→2), then redirects either back to this form or to index-sna.
     */
    public function actionAdvanceChecklist($id)
    {
        /** @var SamlApplications $app */
        $app = $this->findModel($id);

        /** @var Checklist $check */
        $check = $app->checklist;
        if (!$check) {
            throw new NotFoundHttpException("Checklist not found for application #{$id}");
        }

        // 1) bump status (up to “completed”)
        if ($check->checklist_status < Checklist::STATUS_COMPLETED) {
            $check->checklist_status++;
            $check->save(false);
        }

        // 2) decide destination based on the app type
        switch ($app->application_type) {
            case 'current':
                $route = ['index-sch'];
                break;
            case 'approval':
                $route = ['index-approval'];
                break;
            default:
                $route = ['index-sna'];
                break;
        }

        // 3) go there right away
        return $this->redirect($route);
    }

    public function actionIndexApproval()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => SamlApplications::find()->where(['application_type' => 'approval']),
        ]);

        return $this->render('index-approval', [
            'dataProvider' => $dataProvider,
        ]);
    }
}
