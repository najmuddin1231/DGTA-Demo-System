<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BipktArchive $model */
/** @var yii\widgets\ActiveForm $form */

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

                <?php if (!$model->isNewRecord): ?>
                    <div class="card mb-3">
                        <!-- Clickable Header -->
                        <div class="card-header bg-primary text-white" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#uploaded-file-<?= $model->id ?>">
                            <strong>Click here to display uploaded documents</strong>
                        </div>

                        <!-- Collapsible Content -->
                        <div class="collapse" id="uploaded-file-<?= $model->id ?>">
                            <div class="card-body">

                                <?php
                                // Section: File
                                echo "<h6>Uploaded File</h6>";
                                if (!empty($model->file)) {
                                    $fileName = basename($model->file);
                                    echo "<ul>";
                                    echo "<li><a href='" . Yii::getAlias('@web/' . $model->file) . "' target='_blank'>" . Html::encode($fileName) . "</a></li>";
                                    echo "</ul>";
                                } else {
                                    echo "<p class='text-muted'>No file uploaded.</p>";
                                }
                                echo "<hr>";
                                ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>


                <div class="mb-3 row">
                    <label class="col-sm-3">Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'file_name')->textInput(['maxlength' => true, 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Type</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'type')
                            ->dropDownList(
                                ['Minute of Meeting' => 'Minute of Meeting', 'Surat Pekeliling' => 'Surat Pekeliling', 'PMAT' => 'PMAT'],
                                [
                                    'prompt' => 'Select type of document',
                                    'required' => true,
                                ]
                            )
                            ->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">File</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'file')->fileInput(['class' => 'form-control', 'required' => true])->label(false) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>