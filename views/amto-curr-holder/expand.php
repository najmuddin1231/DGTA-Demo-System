<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Expand / Changes';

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
                <label class="col-sm-3">Organization</label>
                <div class="col-sm-9">
                    <?= $form->field($model, 'org_name')->dropDownList(
                        $orgList,
                        [
                            'class' => 'form-control',
                            'prompt' => 'Select Organization',
                            'required' => true,
                        ]
                    )->label(false) ?>
                </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Select</label>
                    <div class="col-sm-9">
                        <div class="card-wrapper border rounded-3 checkbox-checked">
                            <h5>Document Checklist</h5>
                            <h8 class="text-gray">Please choose documents that will be carry forward</h8>
                            <div class="mt-3"> 
                                <div class="form-check my">
                                    <input class="form-check-input" id="flexCheckDefault" type="checkbox" value="">
                                    <label class="form-check-label text-black" for="flexCheckDefault">Formal Instrument / Sponsor Letter</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" id="flexCheckChecked" type="checkbox" value="">
                                    <label class="form-check-label text-black" for="flexCheckChecked">Form 4</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" id="flexCheckChecked" type="checkbox" value="">
                                    <label class="form-check-label text-black" for="flexCheckChecked">Form 12</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" id="flexCheckChecked" type="checkbox" value="">
                                    <label class="form-check-label text-black" for="flexCheckChecked">MTOE</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" id="flexCheckChecked" type="checkbox" value="">
                                    <label class="form-check-label text-black" for="flexCheckChecked">Curriculum</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'submit' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <!-- Show redirect button to index -->
            <?= Html::button('Cancel', [
                'class' => 'btn btn-light',
                'onclick' => 'window.history.back();'
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
