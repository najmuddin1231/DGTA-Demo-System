<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

// use yii\helpers\VarDumper;

// Yii::info('Fetched buletins: ' . VarDumper::dumpAsString($buletins), __METHOD__);

$this->title = 'User Account';
?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4><?= $this->title ?></h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['user-account/create']) ?>';">New <?= $this->title ?><i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>User Role</th>
                            <th>Account Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1; // Initialize counter
                        foreach ($users as $user):
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <a href="<?= Url::to(['user-account/view', 'id' => $user->id]) ?>">
                                        <?= htmlspecialchars($user->rank . ' ' . $user->name) ?>
                                    </a>
                                </td>
                                <td>
                                    <?= htmlspecialchars($user->department->department_name) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($user->designation) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($user->roles) ?>
                                </td>
                                <td>
                                    <?php if ($user->account_status == 1): ?>
                                        <span class="btn btn-success btn-sm">Active</span>
                                    <?php else: ?>
                                        <span class="btn btn-danger btn-sm">Inactive</span>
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