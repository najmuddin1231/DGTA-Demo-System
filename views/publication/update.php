<?php

/** @var yii\web\View $this */
/** @var app\models\Publication $model */

$this->title = 'Update Publication: ' . $model->title;

?>

<div class="publication-update">
    <?= $this->render('_form', [
        'model' => $model,
        'departmentList' => $departmentList,
        'typeList' => $typeList,
    ]) ?>
</div>