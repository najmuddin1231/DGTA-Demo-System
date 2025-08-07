<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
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
                        <?= $form->field($model, 'org_name')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter organization name', ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Organization Type</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'org_type')->dropDownList(
                            [
                                'State Aircraft Operator' => 'State Aircraft Operator',
                                'Commerical Industry' => 'Commercial Industry'
                            ],
                            [
                                'class' => 'form-control',
                                'prompt' => 'Select Organization Type',
                            ]
                            )->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Level</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'level')->textarea(['rows' => 3, 'class' => 'form-control', 'placeholder' => 'Enter level', ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Scope</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'scope')->textarea(['rows' => 3, 'class' => 'form-control', 'placeholder' => 'Enter Scope', ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Cert No.</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'cert_series_no')->textInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Cert Link</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'cer_no')->textInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">MTOE Attachment</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'mtoe_attachment')->fileInput(['class' => 'form-control'])->label(false) ?>

                        <?php if (!$model->isNewRecord && !empty($model->mtoe_attachment)) : ?>
                            <div class="mt-2">
                                <?= Html::a(
                                    Yii::getAlias('@web/' . $model->mtoe_attachment),
                                    Yii::getAlias('@web/' . $model->mtoe_attachment),
                                    ['target' => '_blank']
                                ) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Curriculum Attachment</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'curriculum_attachment')->fileInput(['class' => 'form-control'])->label(false) ?>

                        <?php if (!$model->isNewRecord && !empty($model->curriculum_attachment)) : ?>
                            <div class="mt-2">
                                <?= Html::a(
                                    Yii::getAlias('@web/' . $model->curriculum_attachment),
                                    Yii::getAlias('@web/' . $model->curriculum_attachment),
                                    ['target' => '_blank']
                                ) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>


                <div class="mb-3 row">
                    <label class="col-sm-3">Date Approval</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'date_approval')->textInput([
                            'type' => 'date',
                            'class' => 'form-control',
                            'required' => false,
                        ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Date Due</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'date_due')->textInput([
                            'type' => 'date',
                            'class' => 'form-control',
                            'required' => false,
                        ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Remark</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'remark')->dropDownList(
                            [
                                'Full' => 'Full',
                                'Provisional' => 'Provisional'
                            ],
                            [
                                'class' => 'form-control',
                                'prompt' => 'Select',
                            ]
                            )->label(false) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <!-- Show redirect button to index -->
            <?= Html::button('Cancel', [
                'class' => 'btn btn-light',
                'onclick' => 'window.history.back();'
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
