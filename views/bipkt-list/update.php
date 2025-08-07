<?php

/** @var yii\web\View $this */
/** @var app\models\BipktList $model */

$this->title = 'Update BIPKT Application';
?>

<div class="bipkt-list-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>