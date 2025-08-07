<?php

use yii\helpers\Html;
use yii\helpers\Url;

$currentUserId = Yii::$app->user->identity->id;
?>

<div class="d-flex justify-content-start">
    <?= Html::a('Back',['index'],['class'=> 'btn btn-primary mb-3'])?>
</div>
<div class="card">
<div class="card-header bg-warning">Buletin</div>
<div class="card-body">
    
    <div class="row my-4">
        <div class="col-4">
            <p>Title</p>
        </div>
        <div class="col-8">
            <p><span class="me-1"><?= htmlspecialchars($model->title) ?></span></p>
        </div>
    </div>

    
    <div class="row my-4">
        <div class="col-4">
            <p>Message</p>
        </div>
        <div class="col-8">
            <p><span class="me-1"><?= nl2br(htmlspecialchars($model->message)) ?></span></p>
        </div>
    </div>

    
    <div class="row my-4">
        <div class="col-4">
            <p>By</p>
        </div>
        <div class="col-8">
            <p><span class="me-1"><?= htmlspecialchars($model->user->name) ?></span></p>
        </div>
    </div>

    
    <div class="row my-4">
        <div class="col-4">
            <p>At</p>
        </div>
        <div class="col-8">
            <p><span class="me-1"><?= date('d M Y', strtotime($model->created_at)) ?></span></p>
        </div>
    </div>


    <div class="row my-4">
        <div class="col-4">
            <p>Attachment</p>
        </div>
        <div class="col-8">
            <p>
                <?php

                if($model->file_attachment): ?>
                <a href="<?= Url::to('@web/' . $model->file_attachment) ?>" target="_blank">
                    <?= basename($model->file_attachment) ?>
                </a>

                <?php else: ?>

                    No attachment

                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if ($model->user_id == $currentUserId): ?>
            <div class="mt-4 d-flex justify-content-end">
                <?= Html::a('Update', ['update', 'id' => $model->buletin_id], ['class' => 'btn btn-info me-2']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->buletin_id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        <?php endif; ?>

</div>
</div>
