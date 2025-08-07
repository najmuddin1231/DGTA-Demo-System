<?php

use yii\helpers\Html;
?>
<div class="card">
    <div class="card-header bg-warning">
        <h3 class="panel-title text-white">Department Details</h3>
    </div>
    <div class="card-body">
        <div class="row my-4">
            <div class="col-4">
                <p>Department</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($department->department_name) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Code</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($department->code) ?></span></p>
            </div>
        </div>


        <div class="card-footer text-end mt-4">
            <div class="col-sm-9 offset-sm-3">
                <?= Html::a('<i class="fa fa-pencil-square-o"></i> New', ['department/create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-list"></i> List', ['department/index'], ['class' => 'btn btn-warning', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $department->id], [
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