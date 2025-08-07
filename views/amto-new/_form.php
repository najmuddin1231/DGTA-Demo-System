<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

Yii::info("PS2 Users: " . print_r($ps2Users, true));  // Log the PS2 users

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
                    <label class="col-sm-3">Organization Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'org_name')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter organization name', 'required' => true])->label(false) ?>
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
                                'required' => true,
                            ]
                            )->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Level</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'level')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter level', 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Scope</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'scope')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter Scope', 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Formal Instrument</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'formal_instrument')->fileInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Sponsor Letter</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'sponsor_letter')->fileInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Form 4</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'form_4')->fileInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Form 12</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'form_12')->fileInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>


                <div class="mb-3 row">
                    <label class="col-sm-3">Appointed Personnel (MTOE)</label>
                    <div class="col-sm-9">
                        <?= 
                            $form->field($model, 'mtoe_ps2')->dropDownList(
                                $ps2Users,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Select PS2 Officer',
                                    'required' => true,
                                ]
                            )->label(false)
                        ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Appointed Personnel (Curriculum)</label>
                    <div class="col-sm-9">
                        <?= 
                            $form->field($model, 'curriculum_ps2')->dropDownList(
                                $ps2Users,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Select PS2 Officer',
                                    'required' => true,
                                ]
                            )->label(false)
                        ?>
                    </div>
                </div>

                <?php
                // Generate an array of numbers from 1 to 100
                $numbers = array_combine(range(1, 10), range(1, 10));
                ?>

                <div class="mb-3 row">
                    <label class="col-sm-3">Curriculum Documents Amount</label>
                    <div class="col-sm-9">
                        <?= 
                            $form->field($model, 'curriculum_status')->dropDownList(
                                $numbers,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Select number of documents',
                                    'required' => true,
                                ]
                            )->label(false)
                        ?>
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
