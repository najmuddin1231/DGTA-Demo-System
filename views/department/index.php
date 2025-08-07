<?php

/** @var yii\web\View $this */
use yii\helpers\Url;

// use yii\helpers\VarDumper;

// Yii::info('Fetched buletins: ' . VarDumper::dumpAsString($buletins), __METHOD__);

$this->title = 'Department';
?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
            <h4><?= $this->title ?></h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['department/create']) ?>';">New <?= $this->title ?><i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                <th>No.</th>
                <th>Department</th>
                <th>Code</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1; // Initialize counter
                foreach ($departments as $department): 
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <a href="<?= Url::to(['department/view', 'id' => $department->id]) ?>">
                        <?= htmlspecialchars($department->department_name) ?>
                    </a>
                </td>
                <td>
                    <?= htmlspecialchars($department->code) ?> 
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