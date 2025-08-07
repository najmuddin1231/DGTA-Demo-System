<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BipktList $model */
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
                        <div class="card-header bg-primary text-white" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#pemberhentian-kelayakan-documents-<?= $model->id ?>">
                            <strong>Click here to display uploaded documents</strong>
                        </div>

                        <!-- Collapsible Content -->
                        <div class="collapse" id="pemberhentian-kelayakan-documents-<?= $model->id ?>">
                            <div class="card-body">

                                <?php
                                // Section: Pemberhentian - No Series LSTA
                                echo "<h6>Pemberhentian - No Series LSTA</h6>";
                                if (!empty($model->pbh_ns_lsta)) {
                                    echo "<p><strong>Value:</strong> " . Html::encode($model->pbh_ns_lsta) . "</p>";
                                } else {
                                    echo "<p class='text-muted'>No series LSTA provided for Pemberhentian.</p>";
                                }
                                echo "<hr>";

                                // Section: Pemberhentian - MOM LSTA
                                echo "<h6>Pemberhentian - MOM LSTA</h6>";
                                if (!empty($model->pbh_mom)) {
                                    $fileName = basename($model->pbh_mom);
                                    echo "<ul>";
                                    echo "<li><a href='" . Yii::getAlias('@web/' . $model->pbh_mom) . "' target='_blank'>" . Html::encode($fileName) . "</a></li>";
                                    echo "</ul>";
                                } else {
                                    echo "<p class='text-muted'>No MOM LSTA file uploaded for Pemberhentian.</p>";
                                }
                                echo "<hr>";

                                // Section: Kelayakan Semula - No Series LSTA
                                echo "<h6>Kelayakan Semula - No Series LSTA</h6>";
                                if (!empty($model->kese_ns_lsta)) {
                                    echo "<p><strong>Value:</strong> " . Html::encode($model->kese_ns_lsta) . "</p>";
                                } else {
                                    echo "<p class='text-muted'>No series LSTA provided for Kelayakan Semula.</p>";
                                }
                                echo "<hr>";

                                // Section: Kelayakan Semula - MOM LSTA
                                echo "<h6>Kelayakan Semula - MOM LSTA</h6>";
                                if (!empty($model->kese_mom)) {
                                    $fileName = basename($model->kese_mom);
                                    echo "<ul>";
                                    echo "<li><a href='" . Yii::getAlias('@web/' . $model->kese_mom) . "' target='_blank'>" . Html::encode($fileName) . "</a></li>";
                                    echo "</ul>";
                                } else {
                                    echo "<p class='text-muted'>No MOM LSTA file uploaded for Kelayakan Semula.</p>";
                                }
                                echo "<hr>";

                                // Section: LAE Cert
                                echo "<h6>Kelayakan Semula - MOM LSTA</h6>";
                                if (!empty($model->lae_cert_doc)) {
                                    $fileName = basename($model->lae_cert_doc);
                                    echo "<ul>";
                                    echo "<li><a href='" . Yii::getAlias('@web/' . $model->lae_cert_doc) . "' target='_blank'>" . Html::encode($fileName) . "</a></li>";
                                    echo "</ul>";
                                } else {
                                    echo "<p class='text-muted'>No MOM LSTA file uploaded for Kelayakan Semula.</p>";
                                }
                                echo "<hr>";
                                ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-3 row">
                    <label class="col-sm-3">Organisation Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'organization')->textInput(['maxlength' => true, 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">LAE Certificate Number</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'lae_cert_no')->textInput(['maxlength' => true, 'required' => true])->label(false) ?>
                    </div>
                </div>

                
                <div class="mb-3 row">
                    <label class="col-sm-3">LAE Certificate</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'lae_cert_doc')->fileInput(['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>


                <div class="mb-3 row">
                    <label class="col-sm-3">Date Effective</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'effective_date')->textInput([
                            'type' => 'date',
                            'required' => true
                        ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Pemberhentian - No Series LSTA</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'pbh_ns_lsta')->textInput(['maxlength' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Pemberhentian - MOM LSTA</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'pbh_mom')->fileInput(['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Kelayakan Semula - No Series LSTA</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'kese_ns_lsta')->textInput(['maxlength' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Kelayakan Semula - MOM LSTA</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'kese_mom')->fileInput(['class' => 'form-control'])->label(false) ?>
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