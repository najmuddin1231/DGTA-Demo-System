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
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger'], 
        ],
    ]); ?>

    <div class="card-body custom-input p-5">
        <div class="row">
            <div class="col">

                <div class="mb-3 row">
                    <label class="col-sm-3">Title</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Message</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'message')->textarea(['rows' => 6, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Attachment</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'file_attachment')->fileInput(['class' => 'form-control'])->label(false) ?>

                        <?php if (!$model->isNewRecord && $model->file_attachment): ?>
                            <div class="mt-2">
                                <a href="<?= Yii::getAlias('@web/uploads/') . $model->file_attachment ?>" target="_blank">
                                    <?= Html::encode($model->file_attachment) ?> (Download)
                                </a>
                            </div>
                        <?php endif; ?>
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
