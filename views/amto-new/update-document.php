<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $applicant->org_name;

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
                    <label class="col-sm-3"><?= $document_name ?></label>
                    <div class="col-sm-9">
                        <?= $form->field($applicant, $type)->fileInput(['class' => 'form-control', 'required' => false,])->label(false) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($applicant->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <?= Html::button('Cancel', [
                'class' => 'btn btn-light',
                'onclick' => 'window.history.back();'
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
