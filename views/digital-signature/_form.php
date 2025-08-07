<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Signature $model */
/** @var ActiveForm $form */
?>

<div class="card">
    <div class="card-header">
        <h4><?= Html::encode($this->title) ?></h4>
    </div>
    <div class="card-body custom-input p-5">
        <div class="digital-signature-form">
            <div class="row">
                <div class="col">
                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'errorOptions' => ['class' => 'text-danger'],
                        ],
                    ]); ?>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Name</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'user_id')->dropDownList(
                                $userList,
                                ['prompt' => 'Select User', 'class' => 'form-control', 'required' => true,]
                            )->label(false)
                            ?>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3">Signature</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'signature_blob')->fileInput([
                                'accept' => 'image/png',
                                'class' => 'form-control',
                                'required' => true,
                            ])->hint('Recommended size: 209.9mm width x 67.03mm height. Accepted formats: PNG')
                                ->label(false) ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>