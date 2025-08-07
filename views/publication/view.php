<?php

use yii\helpers\Html;
?>
<div class="card">
    <div class="card-header bg-warning">
        <h3 class="panel-title text-white">Publication Details</h3>
    </div>
    <div class="card-body">
        <div class="row my-4">
            <div class="col-4">
                <p>Title</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($publication->title) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Department</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($publication->department->code) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Document Type</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($publication->type) ?></span></p>
            </div>
        </div>
        
        <div class="row my-4">
            <div class="col-4">
                <p>Date</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= date('d/m/Y', strtotime($publication->date)) ?></span></p>
            </div>
        </div>
        
        <div class="row my-4">
            <div class="col-4">
                <p>Document</p>
            </div>
            <div class="col-8">
                <?php if (!empty($publication->document)) : ?>
                    <p>
                        <a href="<?= Yii::getAlias('@web') . '/' . htmlspecialchars($publication->document) ?>" 
                           target="_blank">
                           <?= $publication->document ?>
                        </a>
                    </p>
                <?php else : ?>
                    <p><span class="text-danger">No document uploaded</span></p>
                <?php endif; ?>
            </div>
        </div>


        <div class="card-footer text-end mt-4">
            <div class="col-sm-9 offset-sm-3">
                <?= Html::a('<i class="fa fa-pencil-square-o"></i> New', ['publication/create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-list"></i> List', ['index', 'type' => $publication->type, 'department' => $publication->department->code ], ['class' => 'btn btn-warning', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $publication->id], ['class' => 'btn btn-primary', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $publication->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
    </div>                
</div>