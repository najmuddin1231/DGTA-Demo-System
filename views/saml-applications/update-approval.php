<?php

/** @var yii\web\View $this */
/** @var app\models\SamlApplications $model */
/** @var app\models\Checklist        $check */

$this->title = 'Update Approval Application';
?>

<div class="saml-applications-update">
    <?= $this->render('_form', [
        'model' => $model,
        'check' => $check,
    ]) ?>
</div>