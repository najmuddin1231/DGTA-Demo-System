<?php

use yii\helpers\Html;
?>
<div class="card">
    <div class="card-header">
        <h3 class="panel-title">Digital Signature Details</h3>
    </div>
    <div class="card-body">
        <div class="row my-4">
            <div class="col-4">
                <p>Name</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->rank . ' ' . $user->name) ?></span></p>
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
                <p>Department</p>
            </div>
            <div class="col-8">
                <p><span class="me-1"><?= htmlspecialchars($user->department->department_name) ?></span></p>
            </div>
        </div>

        <div class="form-group row mar-no">
            <label class="col-4 control-label">Digital Signature </label>
            <div class="col-8">
                <?php if ($signature->signature_blob): ?>
                    <?php
                    $base64 = base64_encode($signature->signature_blob);
                    $src = 'data:image/png;base64,' . $base64;
                    ?>
                    <img src="<?= $src ?>" alt="Digital Signature" class="img-thumbnail border border-secondary rounded" width="30%" />
                <?php else: ?>
                    <p class="text-muted">No signature uploaded yet.</p>
                <?php endif; ?>
            </div>
        </div>


        <div class="card-footer text-end mt-4">
            <div class="col-sm-9 offset-sm-3">
                <?= Html::a('<i class="fa fa-pencil-square-o"></i> New', ['digital-signature/create'], ['class' => 'btn btn-success', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-list"></i> List', ['digital-signature/index'], ['class' => 'btn btn-warning', 'encode' => false]) ?>
                <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $signature->id], [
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