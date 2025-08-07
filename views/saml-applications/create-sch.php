<?php

/** @var yii\web\View              $this */
/** @var app\models\SamlApplications $model */
/** @var app\models\Checklist        $check */

$this->title = 'Create Current Holder Application';

echo $this->render('_form', [
    'model' => $model,
    'check' => $check,
]);
