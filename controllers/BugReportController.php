<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\BugReport;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;


class BugReportController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'index'], // actions to control
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'create'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->level === 'Superadmin';
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'matchCallback' => function ($rule, $action) {
                            return in_array(Yii::$app->user->identity->level, ['PS1','PS2', 'director','Admin']);
                        },
                    ],
                ],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['description'], 'required'],
        ];
    }

    public function actionIndex()
    {
        $bug_reports = BugReport::find()->all();
        return $this->render('index',
            [
                'bug_reports' => $bug_reports,
            ]);
    }

    public function actionCreate()
    {
        $model = new BugReport();
    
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
    
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Report successfully created!');
                    return $this->redirect(['create', 'id' => $model->report_id]);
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
        $model = BugReport::findOne($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['bug-report/index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    protected function findModel($id){
        if (($model = BugReport::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}