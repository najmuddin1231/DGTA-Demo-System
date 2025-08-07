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
                    <label class="col-sm-3">Room Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'room_name')->dropDownList([
                            'meeting room' => 'Meeting Room',
                            'discussion room' => 'Discussion Room',
                            'lobby' => 'Lobby',
                        ], 
                        ['class' => 'form-control',
                        'prompt' => 'Select Room'
                        ])->label(false) ?>
                    </div>
                </div>


                <div class="mb-3 row">
                    <label class="col-sm-3">Booking Date</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'booking_date')->input('date', ['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Start Time</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'start_time')->input('time', ['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">End Time</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'end_time')->input('time', ['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Purpose</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'purpose')->textInput([
                            'class' => 'form-control',
                            'placeholder' => 'Enter purpose of booking'
                        ])->label(false) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <?= Html::a('Cancel', 'javascript:history.back()', ['class' => 'btn btn-light']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
