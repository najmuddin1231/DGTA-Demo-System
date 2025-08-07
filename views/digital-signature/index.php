<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Digital Signature';
?>


<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4><?= $this->title ?></h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['digital-signature/create']) ?>';">New Signature<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Signature</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($signatures as $signature): ?>
                            <tr>
                                <td>
                                    <a href="<?= Url::to(['digital-signature/view', 'id' => $signature->user_id]) ?>">
                                        <?= htmlspecialchars($signature->user_id) ?>
                                    </a>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $signature->user->rank
                                            . ' '
                                            . $signature->user->name
                                    ) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($signature->user->department->code) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($signature->user->designation) ?>
                                </td>
                                <td>
                                    <?php if ($signature->signature_blob): ?>
                                        <?php
                                        // Encode the blob into base64
                                        $base64 = base64_encode($signature->signature_blob);
                                        // Define the image MIME type (assume PNG)
                                        $src = 'data:image/png;base64,' . $base64;
                                        ?>
                                        <img src="<?= $src ?>" width="100" />
                                    <?php else: ?>
                                        <span class="text-muted">No Signature</span>
                                    <?php endif; ?>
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