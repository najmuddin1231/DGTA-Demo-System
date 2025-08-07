<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Generate Password Hash and Auth Key';
?>

<div class="site-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-6">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'password')->passwordInput(['maxlength' => true, 'class' => 'form-control'])->label('Enter Password') ?>

            <div class="form-group">
                <?= Html::submitButton('Generate Hash and Auth Key', ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <?php if ($passwordHash): ?>
                <h3>Generated Password Hash</h3>
                <p><?= Html::encode($passwordHash) ?></p>
            <?php endif; ?>

            <?php if ($authKey): ?>
                <h3>Generated Auth Key</h3>
                <p><?= Html::encode($authKey) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
