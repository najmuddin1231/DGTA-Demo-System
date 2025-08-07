<?php

namespace app\controllers;

use app\models\AmtoExpand;

class AmtoExpandController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $amto_expands= AmtoExpand::find()->all();
        return $this->render('index',[
            'amto_expands' => $amto_expands,
        ]);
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
