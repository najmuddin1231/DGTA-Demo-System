<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */

?>

<div class="card">
    <div class="card-header">
        <h4><?= Html::encode($this->title) ?></h4>
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'document-form',
        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger'],
        ],
    ]); ?>

    <div class="card-body custom-input p-5">
        <div class="row">
            <div class="col">

                <div class="mb-3 row">
                    <label class="col-sm-3">Document Title</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Department</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'department_id')->dropDownList(
                            $departmentList,
                            ['prompt' => 'Select Department', 'class' => 'form-control', 'id' => 'department']
                        )->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Document Type</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'type')->dropDownList(
                            [],
                            ['prompt' => 'Select Type', 'class' => 'form-control', 'id' => 'document-type']
                        )->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Date Upload</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'date')->input('date', ['class' => 'form-control'])->label(false) ?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3">Document</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'document')->fileInput(['class' => 'form-control'])->label(false) ?>
                        <?php if (!$model->isNewRecord && !empty($model->document)) : ?>
                            <p>
                                Current File: 
                                <a href="<?= Yii::getAlias('@web') . '/' . Html::encode($model->document) ?>" target="_blank">
                                    <?= basename($model->document) ?>
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary me-3', 'id' => 'submit-btn']) ?>
            <?= Html::a('Cancel', 'javascript:history.back()', ['class' => 'btn btn-light']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<JS

document.addEventListener("DOMContentLoaded", function() {
    // Function to update the document type based on the department selection
    function updateDocumentTypeOptions() {
        let department = document.getElementById("department").value.trim(); // Get selected department ID
        console.log("Selected Department ID:", department); // Log the value for debugging

        let documentType = document.getElementById("document-type");

        // Clear existing options
        documentType.innerHTML = "";

        // Add prompt option
        let optionPrompt = new Option("Select Type", "");
        documentType.add(optionPrompt); // Default value

        // Define new options
        let optionManual = new Option("Manual", "Manual");
        let optionForm = new Option("Form", "Form");

        // If department ID is 8 or 9, allow only "Manual" (no "Form")
        if (department === "8" || department === "9") {
            documentType.add(optionManual);
        } 
        // If department is "MSTAP" or "UAS", allow only "Manual"
        else if (department === "MSTAP" || department === "UAS") {
            documentType.add(optionManual);
        } 
        // Allow both "Manual" and "Form" for other departments
        else {
            documentType.add(optionManual);
            documentType.add(optionForm);
        }
    }

    // Trigger the function whenever the department dropdown changes
    document.getElementById("department").addEventListener("change", updateDocumentTypeOptions);

    // Run once on page load
    updateDocumentTypeOptions();
});

JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>
