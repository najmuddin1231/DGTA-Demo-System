<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */

?>

<div class="card">
    <div class="card-header">
        <h4><?= Html::encode($this->title) ?></h4>
    </div>

    <?php $form = ActiveForm::begin([

        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger'], 
        ],
    ]); ?>

    <div class="card-body custom-input p-5">
        <div class="row">
            <div class="col">

                <div class="mb-3 row">
                    <label class="col-sm-3">Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">User ID</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'id')->input('number', ['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Rank</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'rank')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Department</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'level')->dropDownList([
                            $departments,
                        ], ['class' => 'form-control', 'prompt' => 'Select Department'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Designation</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'designation')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Level</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'level')->dropDownList([
                            'Director' => 'Director',
                            'PS1' => 'PS1',
                            'PS2' => 'PS2',
                            'PW' => 'PW',
                            'PTTK' => 'PTTK',
                        ], ['class' => 'form-control', 'prompt' => 'Select Level'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">User Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'username')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Password</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'password_hash')->passwordInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Account Status</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'account_status')->dropDownList([
                            1 => 'Active',  // Active = 1
                            0 => 'Inactive' // Inactive = 0
                        ], [
                            'class' => 'form-control',
                            'prompt' => 'Select Account Status'
                        ])->label(false) ?>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
