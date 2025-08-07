<?php

/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$userlevel = Yii::$app->user->identity->level ?? 'default'; // Get user level, default if not set

?>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= Yii::$app->session->getFlash('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= Yii::$app->session->getFlash('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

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
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Enter the main issue', 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Description</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'description')->textarea(['rows' => 6, 'class' => 'form-control', 'placeholder' => 'Enter your description', 'required' => true])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">File Input (e.g. screenshot)</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'file_attachment')->fileInput(['class' => 'form-control'])->label(false) ?>

                        <?php if (!$model->isNewRecord && $model->file_attachment): ?>
                            <div class="mt-2">
                                <a href="<?= Yii::getAlias('@web/') . $model->file_attachment ?>" target="_blank">
                                    <?= Html::encode($model->file_attachment) ?> (Download)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (in_array($userlevel, ['Superadmin'])): ?>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Status</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'status')->dropDownList([
                                'Open' => 'Open',
                                'In Progress' => 'In Progress',
                                'Closed' => 'Closed',
                            ])->label(false) ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3']) ?>
            <?php if (in_array($userlevel, ['Superadmin'])): ?>
                <!-- Show redirect button to index -->
                <?= Html::a('Cancel', ['bug-report/index'], ['class' => 'btn btn-light']) ?>
            <?php else: ?>
                <!-- Show reset button -->
                <input class="btn btn-light" type="reset" value="Clear Form">
            <?php endif; ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>