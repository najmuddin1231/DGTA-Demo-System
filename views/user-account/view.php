<?php

use yii\helpers\Html;
?>
<div class="card">
    <div class="card-header bg-warning">
        <h3 class="panel-title text-white">Account Details</h3>
    </div>
    <div class="card-body">

        <div class="row my-4">
            <div class="col-4">
                <p>Name</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->name) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Military No.</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->id) ?></span></p>
            </div>
        </div>
        
        <div class="row my-4">
            <div class="col-4">
                <p>Department</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->department->department_name) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Designation</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->designation) ?></span></p>
            </div>
        </div>
        <div class="row my-4">
            <div class="col-4">
                <p>Roles</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->roles) ?></span></p>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">
                <p>Designation</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->level) ?></span></p>
            </div>
        </div>

        
        <div class="row my-4">
            <div class="col-4">
                <p>Account Status</p>
            </div>
            <div class="col-8">
                <p>
                  <?php if ($user->account_status == 1): ?>
                    <span class="btn btn-success btn-sm">Active</span>
                  <?php else: ?>
                    <span class="btn btn-danger btn-sm">Inactive</span>
                  <?php endif; ?>
                </p>
            </div>
        </div>


        <div class="card-footer text-end mt-4">
            <div class="col-sm-9 offset-sm-3">
                <?= Html::a('<i class="fa fa-pencil-square-o"></i> New', ['user-account/create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-list"></i> List', ['user-account/index'], ['class' => 'btn btn-warning', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $user->id], [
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