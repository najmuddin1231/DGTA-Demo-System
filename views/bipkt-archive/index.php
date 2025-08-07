<?php

use yii\helpers\Url;

?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>File Archive</h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['bipkt-archive/create']) ?>';">Create File<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>File</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($dataProvider->getModels() as $model): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($model->file_name) ?></td>
                                <td><?= htmlspecialchars($model->type) ?></td>
                                <td>
                                    <?php
                                    $uniqueId = 'file-link-' . $model->id;

                                    if (!empty($model->file)): ?>
                                        <span
                                            class="badge bg-primary"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            View File
                                        </span>
                                        <div id="<?= $uniqueId ?>" class="d-none mt-2">
                                            <a href="<?= Yii::getAlias('@web/' . $model->file) ?>" target="_blank">
                                                <?= htmlspecialchars(basename($model->file)) ?>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">No File</span>
                                    <?php endif; ?>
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