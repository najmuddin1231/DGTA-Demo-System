<?php

use yii\helpers\Url;
use yii\helpers\Json

?>

<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>Approval LSTA</h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['bipkt-list/create']) ?>';">Create New Application<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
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
                            <th>LAE Cert No</th>
                            <th>Date Effective</th>
                            <th>Pemberhentian</th>
                            <th>Kelayakan Semula</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($dataProvider->getModels() as $model): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($model->organization) ?></td>
                                <td><?= htmlspecialchars($model->name) ?></td>
                                <td>
                                    <a href="<?= Yii::getAlias('@web/' . $model->lae_cert_doc)  ?>">
                                        <?= htmlspecialchars($model->lae_cert_no ?? '') ?>
                                    </a>
                                </td>
                                <td><?= !empty($model->effective_date) ? date('d/m/Y', strtotime($model->effective_date)) : '' ?></td>
                                <td>
                                    <?php
                                    $uniqueId = 'pbh-info-' . $model->id;
                                    $hasInfo = !empty($model->pbh_ns_lsta) || !empty($model->pbh_date) || !empty($model->pbh_mom);

                                    if ($hasInfo): ?>
                                        <span
                                            class="badge bg-primary"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <?= !empty($model->pbh_ns_lsta) ? htmlspecialchars($model->pbh_ns_lsta) : 'Partial info' ?>
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1">

                                            <?php if (!empty($model->pbh_mom)): ?>
                                                <div class="mt-1">
                                                    <a href="<?= Yii::getAlias('@web/' . $model->pbh_mom) ?>" target="_blank" class="badge bg-success text-decoration-none">
                                                        View MOM File
                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <div class="mt-1">
                                                    <span class="badge bg-danger">No MOM File</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            No information
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $uniqueId = 'kese-info-' . $model->id;
                                    $hasInfo = !empty($model->kese_ns_lsta) || !empty($model->kese_mom);

                                    if ($hasInfo):
                                        $badgeColor = !empty($model->kese_ns_lsta) ? 'bg-success' : 'bg-warning';
                                    ?>
                                        <span
                                            class="badge <?= $badgeColor ?>"
                                            style="cursor: pointer;"
                                            onclick="document.getElementById('<?= $uniqueId ?>').classList.toggle('d-none')">
                                            <?= !empty($model->kese_ns_lsta) ? htmlspecialchars($model->kese_ns_lsta) : 'KESE Info' ?>
                                        </span>

                                        <div id="<?= $uniqueId ?>" class="d-none mt-1">
                                            <?php if (!empty($model->kese_mom)): ?>
                                                <div class="mt-1">
                                                    <a href="<?= Yii::getAlias('@web/' . $model->kese_mom) ?>" target="_blank" class="badge bg-success text-decoration-none">
                                                        View MoM File
                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <div class="mt-1">
                                                    <span class="badge bg-danger">No MoM File</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            No information
                                        </span>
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