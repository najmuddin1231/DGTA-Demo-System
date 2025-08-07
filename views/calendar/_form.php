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
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter the title', 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Location</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'location')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter the location', 'required' => true])->label(false) ?>
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <label class="col-sm-3">Type</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'type')->dropDownList([
                            'ED' => 'Event Date',
                            'PH' => 'Public Holiday',
                        ], [
                            'prompt' => ['text' => 'Select type of event', 'options' => ['disabled' => true, 'selected' => true]],'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Eligibility</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'eligibility')->dropDownList([
                            'AMP' => 'All Military Personnel',
                            'CO' => 'Commissioned Officers',
                            'NCO' => 'Non-Commissioned Officers',
                            'SOF' => 'Special Operation Forces',
                            'TEU' => 'Technical & Engineering Units',
                        ], [
                            'prompt' => ['text' => 'Select eligibility', 'options' => ['disabled' => true, 'selected' => true]],'required' => true])->label(false) ?>
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <label class="col-sm-3">Start Date & Time</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'start_datetime')->input('datetime-local', [
                            'value' => $model->start_datetime ? date('Y-m-d\TH:i', strtotime($model->start_datetime)) : null, 'prompt' => ['text' => 'Select eligibility', 'options' => ['disabled' => true, 'selected' => true]]
                        ])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">End Date & Time</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'end_datetime')->input('datetime-local', [
                            'value' => $model->end_datetime ? date('Y-m-d\TH:i', strtotime($model->end_datetime)) : null, 'prompt' => ['text' => 'Select eligibility', 'options' => ['disabled' => true, 'selected' => true]]
                        ])->label(false) ?>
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
