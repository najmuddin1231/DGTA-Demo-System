<?php

/** @var yii\web\View $this */
use yii\helpers\Url;

// use yii\helpers\VarDumper;

// Yii::info('Fetched buletins: ' . VarDumper::dumpAsString($buletins), __METHOD__);

$this->title = 'Buletin';
?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
            <h4><?= $this->title ?></h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['buletin/create']) ?>';">New Buletin<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                <th>Title</th>
                <th>By</th>
                <th>Date Posted</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($buletins as $buletin): ?>
                <tr>
                    <td>
                        <a href="<?= Url::to(['buletin/view', 'id' => $buletin->buletin_id]) ?>">
                            <?= htmlspecialchars($buletin->title) ?>
                        </a>
                    </td>
                    <td>
                        <?= htmlspecialchars($buletin->user->name) ?> 
                    </td>
                    <td>
                        <?= date('d M Y', strtotime($buletin->created_at ?? '')) ?>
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