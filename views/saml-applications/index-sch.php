<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Checklist;

$categoryOptions = [
    'a' => 'CAT A',
    'b1_1' => 'CAT B1.1',
    'b1_2' => 'CAT B1.2',
    'b1_3' => 'CAT B1.3',
    'b1_4' => 'CAT B1.4',
    'b2' => 'CAT B2',
    'c1' => 'CAT C1',
    '22' => 'CAT C2',
    'lae' => 'CAT LAE',
];

$typeLabels = [
    'b_t' => 'Basic Training',
    't_t' => 'Type Training',
    'e_t' => 'Experience',
];


?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>Current Holder</h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['saml-applications/create-sch']) ?>';">Create Current Holder<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Organisation Name</th>
                            <th>Name</th>
                            <th>License Series</th>
                            <th>Category</th>
                            <th>Type Rating</th>
                            <th>Form 19</th>
                            <th>Evidence</th>
                            <th>SAML Checklist</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($dataProvider->getModels() as $model): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($model->org_name) ?></td>
                                <td><?= htmlspecialchars($model->name) ?></td>
                                <td>
                                    <?php
                                    $uniqueId = 'siri-lesen-file-' . $model->id;

                                    if (!empty($model->siri_lesen_file)): ?>
                                        <span
                                            class="badge bg-primary"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <?= !empty($model->siri_lesen) ? htmlspecialchars($model->siri_lesen) : 'View License File' ?>
                                        </span>
                                        <div id="<?= $uniqueId ?>" class="d-none mt-1">
                                            <a href="<?= Yii::getAlias('@web/' . $model->siri_lesen_file) ?>" target="_blank">
                                                <?= htmlspecialchars(basename($model->siri_lesen_file)) ?>
                                            </a>
                                        </div>

                                    <?php elseif (!empty($model->siri_lesen)): ?>
                                        <span class="badge bg-warning">
                                            <?= htmlspecialchars($model->siri_lesen) ?>
                                        </span>

                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            No provided
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $categories = $model->samlCategories;
                                    $catCount = count($categories);
                                    $uniqueId = 'category-list-' . $model->id;

                                    if ($catCount === 0): ?>
                                        <span class="badge bg-danger">No Category</span>

                                    <?php elseif ($catCount <= 1): ?>
                                        <?php foreach ($categories as $category): ?>
                                            <span class="badge rounded-pill bg-primary">
                                                <?= htmlspecialchars($categoryOptions[$category->category] ?? $category->category) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span
                                            class="badge bg-primary mb-1 d-inline-block"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <i class="fa fa-tags me-1"></i> <?= $catCount ?> Categories
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1">
                                            <?php foreach ($categories as $category): ?>
                                                <span class="badge rounded-pill bg-primary me-1 mb-1">
                                                    <?= htmlspecialchars($categoryOptions[$category->category] ?? $category->category) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $files = $model->samlTypeRatings;
                                    $fileCount = count($files);
                                    $uniqueId = 'tr-files-' . $model->id; // for toggling
                                    if ($fileCount > 0): ?>
                                        <span
                                            class="badge bg-info mb-1 d-inline-block"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <i class="fa fa-paperclip me-1"></i> <?= $fileCount ?> file<?= $fileCount > 1 ? 's' : '' ?>
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1" style="line-height: 1.6;">
                                            <?php foreach ($files as $file): ?>
                                                <a href="<?= Yii::getAlias('@web/' . $file->type_rating) ?>" target="_blank">
                                                    <?= htmlspecialchars(basename($file->type_rating)) ?>
                                                </a><br>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-danger">No files</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $forms = [
                                        '19A' => $model->form_19a ?? null,
                                        '19B' => $model->form_19b ?? null,
                                        '19C' => $model->form_19c ?? null,
                                        '19D' => $model->form_19d ?? null,
                                        '19E' => $model->form_19e ?? null,
                                    ];

                                    $providedParts = [];
                                    foreach ($forms as $label => $file) {
                                        if (!empty($file)) {
                                            $providedParts[] = $label;
                                        }
                                    }

                                    $displayLabel = implode(', ', $providedParts);
                                    $uniqueId = 'form-19-files-' . $model->id;
                                    ?>

                                    <?php if (!empty($providedParts)): ?>
                                        <span
                                            class="badge bg-info mb-1 d-inline-block"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <i class="fa fa-paperclip me-1"></i> <?= $displayLabel ?>
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1" style="line-height: 1.5;">
                                            <?php foreach ($forms as $label => $file): ?>
                                                <?php if (!empty($file)): ?>
                                                    <div>
                                                        <strong><?= $label ?></strong><br>
                                                        <?= \yii\helpers\Html::a(
                                                            \yii\helpers\Html::encode(basename($file)),
                                                            Yii::getAlias('@web/' . $file),
                                                            ['target' => '_blank']
                                                        ) ?>
                                                    </div>
                                                    <hr style="margin: 6px 0;">
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-danger">No files</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $files = $model->samlEvidences;
                                    $fileCount = count($files);
                                    $uniqueId = 'evidence-files-' . $model->id;

                                    if ($fileCount > 0): ?>
                                        <span
                                            class="badge bg-info mb-1 d-inline-block"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <i class="fa fa-paperclip me-1"></i> <?= $fileCount ?> file<?= $fileCount > 1 ? 's' : '' ?>
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1" style="line-height: 1.5;">
                                            <?php
                                            $grouped = \yii\helpers\ArrayHelper::index($files, null, 'type');
                                            foreach (['b_t', 't_t', 'e_t'] as $type):
                                                if (!empty($grouped[$type])):
                                                    echo "<div><strong>" . ($typeLabels[$type] ?? $type) . "</strong><br>";
                                                    foreach ($grouped[$type] as $evidence):
                                                        echo \yii\helpers\Html::a(
                                                            \yii\helpers\Html::encode(basename($evidence->file_path)),
                                                            Yii::getAlias('@web/' . $evidence->file_path),
                                                            ['target' => '_blank']
                                                        ) . "<br>";
                                                    endforeach;
                                                    echo "</div><hr style='margin: 6px 0;'>";
                                                endif;
                                            endforeach;
                                            ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-danger">No files</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $check = $model->checklist;
                                    if ($check) {
                                        $url   = Url::to(['saml-applications/checklist', 'id' => $model->id]);
                                        switch ($check->checklist_status) {
                                            case Checklist::STATUS_CLEAR:
                                                $label = 'Not Started';
                                                $class = 'badge-danger';
                                                break;
                                            case Checklist::STATUS_PARTIAL:
                                                $label = 'Pending';
                                                $class = 'badge-warning';
                                                break;
                                            case Checklist::STATUS_COMPLETED:
                                                $label = 'Completed';
                                                $class = 'badge-success';
                                                break;
                                            default:
                                                $label = 'N/A';
                                                $class = 'bg-secondary';
                                        }
                                        echo Html::a(
                                            "<span class='badge rounded-pill {$class}'>$label</span>",
                                            $url
                                        );
                                    } else {
                                        echo Html::a(
                                            'Create Checklist',
                                            ['saml-applications/create-checklist', 'id' => $model->id],
                                            ['class' => 'btn btn-sm btn-outline-secondary']
                                        );
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    switch ($model->status) {
                                        case 0:
                                            echo '<span class="badge bg-warning">In Progress</span>';
                                            break;
                                        case 1:
                                            echo '<span class="badge bg-danger">Rejected</span>';
                                            break;
                                        case 2:
                                            echo '<span class="badge bg-success">Verified</span>';
                                            break;
                                        default:
                                            echo '<span class="badge bg-secondary">Unknown</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <?= \yii\helpers\Html::a('<i class="fa fa-pencil text-warning me-3"></i>', ['update', 'id' => $model->id], [
                                            'title' => 'Edit',
                                        ]) ?>
                                        <?= \yii\helpers\Html::a('<i class="fa fa-trash text-danger"></i>', ['delete', 'id' => $model->id], [
                                            'title' => 'Delete',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this item?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Zero Configuration  Ends-->