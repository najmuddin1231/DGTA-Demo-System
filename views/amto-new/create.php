<?php

/** @var yii\web\View $this */

$this->title = 'Add New Applicant';

echo $this->render('_form', [
    'model' => $model,
    'ps2Users' => $ps2Users
])

?>