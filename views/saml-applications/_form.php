<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Checklist;

/** @var yii\web\View $this */
/** @var app\models\SamlApplications $model */
/** @var app\models\Checklist       $check */

$categoryOptions = [
    'a'    => 'CAT A',
    'b1'   => 'CAT B1',
    'b1_1' => 'CAT B1.1',
    'b1_2' => 'CAT B1.2',
    'b1_3' => 'CAT B1.3',
    'b1_4' => 'CAT B1.4',
    'b2'   => 'CAT B2',
    'c1'   => 'CAT C1',
    '22'   => 'CAT C2',
    'lae'  => 'CAT LAE',
];

// Prepare selected categories (if updating)
$selectedCategories = !$model->isNewRecord
    ? array_map(fn($c) => $c->category, $model->samlCategories)
    : [];

?>

<div class="card">
    <div class="card-header">
        <h4><?= Html::encode($this->title) ?></h4>
    </div>

    <?php $form = ActiveForm::begin([
        'options'     => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'errorOptions' => ['class' => 'text-danger'],
        ],
    ]); ?>

    <div class="card-body custom-input p-5">
        <div class="row">
            <div class="col">

                <!-- Collapsible uploaded-documents section (for updates) -->
                <?php if (!$model->isNewRecord): ?>
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white" style="cursor:pointer;"
                            data-bs-toggle="collapse"
                            data-bs-target="#uploaded-documents-<?= $model->id ?>">
                            <strong>Click here to display uploaded documents</strong>
                        </div>
                        <div class="collapse" id="uploaded-documents-<?= $model->id ?>">
                            <div class="card-body">
                                <!-- Siri Lesen -->
                                <h6>License Series</h6>
                                <?php if ($model->siri_lesen !== null): ?>
                                    <p><strong>Value:</strong> <?= Html::encode($model->siri_lesen) ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No license series value provided.</p>
                                <?php endif; ?>
                                <?php if ($model->siri_lesen_file): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->siri_lesen_file) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->siri_lesen_file)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No license file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <!-- BoSTA SAML -->
                                <h6>BoSTA SAML Series</h6>
                                <?php if ($model->siri_bosta_saml !== null): ?>
                                    <p><strong>Value:</strong> <?= Html::encode($model->siri_bosta_saml) ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No BoSTA SAML series value provided.</p>
                                <?php endif; ?>
                                <?php if ($model->siri_bosta_saml_file): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->siri_bosta_saml_file) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->siri_bosta_saml_file)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No BoSTA SAML file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <!-- Type Rating Files -->
                                <h6>Type Rating Files</h6>
                                <?php if (!empty($model->samlTypeRatings)): ?>
                                    <ul>
                                        <?php foreach ($model->samlTypeRatings as $rating): ?>
                                            <li>
                                                <a href="<?= Yii::getAlias('@web/' . $rating->type_rating) ?>"
                                                    target="_blank">
                                                    <?= Html::encode(basename($rating->type_rating)) ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No type rating files uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <!-- Form 19 -->
                                <h6>Form 19A</h6>
                                <?php if ($model->form_19a): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->form_19a) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->form_19a)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <h6>Form 19B</h6>
                                <?php if ($model->form_19b): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->form_19b) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->form_19b)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <h6>Form 19C</h6>
                                <?php if ($model->form_19c): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->form_19c) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->form_19c)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <h6>Form 19D</h6>
                                <?php if ($model->form_19d): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->form_19d) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->form_19d)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <h6>Form 19E</h6>
                                <?php if ($model->form_19e): ?>
                                    <ul>
                                        <li>
                                            <a href="<?= Yii::getAlias('@web/' . $model->form_19e) ?>"
                                                target="_blank">
                                                <?= Html::encode(basename($model->form_19e)) ?>
                                            </a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded.</p>
                                <?php endif; ?>
                                <hr>

                                <!-- Evidence Groups -->
                                <?php
                                $grouped = \yii\helpers\ArrayHelper::index(
                                    $model->samlEvidences,
                                    null,
                                    'type'
                                );
                                $labels = ['b_t' => 'Basic Training', 't_t' => 'Type Training', 'e_t' => 'Experience'];
                                foreach (['b_t', 't_t', 'e_t'] as $type):
                                    $label = $labels[$type];
                                ?>
                                    <h6><?= $label ?></h6>
                                    <?php if (!empty($grouped[$type])): ?>
                                        <ul>
                                            <?php foreach ($grouped[$type] as $e): ?>
                                                <li>
                                                    <a href="<?= Yii::getAlias('@web/' . $e->file_path) ?>"
                                                        target="_blank">
                                                        <?= Html::encode(basename($e->file_path)) ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted">No files uploaded.</p>
                                    <?php endif; ?>
                                    <hr>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Basic fields -->
                <div class="mb-3 row">
                    <label class="col-sm-3">Organisation Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'org_name')
                            ->textInput(['maxlength' => true, 'required' => true])
                            ->label(false) ?>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3">Name</label>
                    <div class="col-sm-9">
                        <?= $form->field($model, 'name')
                            ->textInput(['maxlength' => true, 'required' => true])
                            ->label(false) ?>
                    </div>
                </div>

                <!-- Category -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">Category</label>
                    <div class="col-sm-9">
                        <div class="row">
                            <?php foreach ($categoryOptions as $value => $label): ?>
                                <div class="col-md-4">
                                    <div class="btn-group select-checkbox" role="group">
                                        <input type="checkbox"
                                            class="form-check-input"
                                            name="category[]"
                                            value="<?= $value ?>"
                                            id="category_<?= $value ?>"
                                            <?= in_array($value, $selectedCategories) ? 'checked' : '' ?>>
                                        <label class="form-check-label"
                                            for="category_<?= $value ?>">
                                            <?= $label ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Type Rating upload -->
                <div class="mb-3 row">
                    <label class="col-sm-3">Type Rating</label>
                    <div class="col-sm-9">
                        <input type="file" id="type_rating" name="type_rating[]"
                            class="form-control" multiple>
                        <small class="form-text text-muted">
                            You can select multiple files (PDF, DOC, JPG, PNG, etc.).
                        </small>
                    </div>
                </div>

                <!-- Siri Lesen & BoSTA SAML (new/current only) -->
                <?php if ($model->application_type !== 'new'): ?>
                    <div class="mb-3 row">
                        <label class="col-sm-3">License Series</label>
                        <div class="col-sm-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'siri_lesen')
                                        ->textInput(['maxlength' => true])
                                        ->label(false) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'siri_lesen_file')
                                        ->fileInput(['class' => 'form-control'])
                                        ->label(false) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">BoSTA SAML Series</label>
                        <div class="col-sm-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'siri_bosta_saml')
                                        ->textInput(['maxlength' => true])
                                        ->label(false) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'siri_bosta_saml_file')
                                        ->fileInput(['class' => 'form-control'])
                                        ->label(false) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Forms & Evidence (not for approval) -->
                <?php if ($model->application_type !== 'approval'): ?>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Form 19A</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'form_19a')
                                ->fileInput(['class' => 'form-control'])
                                ->label(false) ?>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Form 19B</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'form_19b')
                                ->fileInput(['class' => 'form-control'])
                                ->label(false) ?>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Form 19C</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'form_19c')
                                ->fileInput(['class' => 'form-control'])
                                ->label(false) ?>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Form 19D</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'form_19d')
                                ->fileInput(['class' => 'form-control'])
                                ->label(false) ?>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Form 19E</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'form_19e')
                                ->fileInput(['class' => 'form-control'])
                                ->label(false) ?>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Basic Training Evidence</label>
                        <div class="col-sm-9">
                            <input type="file" name="evidence_basic[]" multiple
                                class="form-control">
                            <small class="form-text text-muted">
                                You can select multiple files.
                            </small>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Type Training Evidence</label>
                        <div class="col-sm-9">
                            <input type="file" name="evidence_type_training[]" multiple
                                class="form-control">
                            <small class="form-text text-muted">
                                You can select multiple files.
                            </small>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3">Experience Training Evidence</label>
                        <div class="col-sm-9">
                            <input type="file" name="evidence_experience[]" multiple
                                class="form-control">
                            <small class="form-text text-muted">
                                You can select multiple files.
                            </small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Checklist & Status & Application Type (updates only) -->
                <?php if (!$model->isNewRecord): ?>

                    <!-- ✅ Updated: hidden input for approval, dropdown otherwise -->
                    <?php if ($model->application_type === 'approval'): ?>
                        <?= Html::activeHiddenInput($check, 'checklist_status') ?>
                    <?php else: ?>
                        <div class="mb-3 row">
                            <label class="col-sm-3">SAML Checklist</label>
                            <div class="col-sm-9">
                                <?= $form->field($check, 'checklist_status')
                                    ->dropDownList(
                                        [
                                            Checklist::STATUS_CLEAR     => 'Not Started',
                                            Checklist::STATUS_PARTIAL   => 'Pending',
                                            Checklist::STATUS_COMPLETED => 'Completed',
                                        ],
                                        [
                                            'prompt' => [
                                                'text'    => 'Select Status',
                                                'options' => ['disabled' => true, 'hidden' => true]
                                            ],
                                            'class' => 'form-select',
                                        ]
                                    )
                                    ->label(false) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3 row">
                        <label class="col-sm-3">Status</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'status')
                                ->dropDownList(
                                    [0 => 'In Progress', 1 => 'Rejected', 2 => 'Verified'],
                                    ['prompt' => ['text' => 'Select Application Status', 'options' => ['disabled' => true, 'hidden' => true]]]
                                )
                                ->label(false) ?>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3">Application Type</label>
                        <div class="col-sm-9">
                            <?= $form->field($model, 'application_type')
                                ->dropDownList(
                                    ['new' => 'New Application', 'current' => 'Current Holder', 'approval' => 'Approval Application'],
                                    ['prompt' => ['text' => 'Select Application Type', 'options' => ['disabled' => true, 'hidden' => true]]]
                                )
                                ->label(false) ?>
                        </div>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Create' : 'Update',
                ['class' => 'btn btn-primary']
            ) ?>
            <button type="button" class="btn btn-light" onclick="history.back()">Cancel</button>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>