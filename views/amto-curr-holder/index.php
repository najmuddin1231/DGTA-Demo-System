<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>


<!-- Zero Configuration  Starts-->
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>AMTO Current Holder</h4>
                <div>
                  <button class="btn btn-secondary" onclick="window.location.href='<?=Url::to(['create'])?>'" type="button" data-bs-toggle="tooltip" data-bs-original-title="btn btn-primary">Add Current Holder<i class="fa fa-plus" style="color:white; margin-left:10px; font-size:12px;"></i></button>
                  <button class="btn btn-primary" onclick="window.location.href='<?=Url::to(['expand'])?>'" type="button" data-bs-toggle="tooltip" data-bs-original-title="btn btn-primary">Expand / Changes<i class="fa fa-plus" style="color:white; margin-left:10px; font-size:12px;"></i></button>
                </div>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                  <th>No.</th>
                  <th>Organisation</th>
                  <th>Organisation Type</th>
                  <th>Level</th>
                  <th>Scope</th>
                  <th>Cert No.</th>
                  <th>Date Approval</th>
                  <th>Date Due</th>
                  <th>MTOE</th>
                  <th>Curriculum</th>
                  <th>Remark</th>
                  <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1; // Initialize counter
                    foreach ($current_holders as $current_holder): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <?= htmlspecialchars($current_holder->org_name) ?> 
                    </td>
                    <td>
                        <?= htmlspecialchars($current_holder->org_type) ?> 
                    </td>
                    <td>
                        <?= htmlspecialchars($current_holder->level) ?> 
                    </td>
                    <td>
                        <?= nl2br(Html::encode($current_holder->scope)) ?>
                    </td>
                    <td>
                        <a href="<?= $current_holder->cer_no ?>">
                            <?= htmlspecialchars($current_holder->cert_series_no ?? '') ?>
                        </a>
                    <td>
                        <?= htmlspecialchars($current_holder->date_approval ?? '') ?> 
                    </td>
                    <td>
                        <?= htmlspecialchars($current_holder->date_ ?? '') ?> 
                    </td>
                    <td>
                        <?php if (!empty($current_holder->mtoe_attachment)): ?>
                            <a href="<?= Url::to([$current_holder->mtoe_attachment]) ?>">
                                <span class="badge rounded-pill badge-secondary">Details >></span>
                            </a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if (!empty($current_holder->curriculum_attachment)): ?>
                            <a href="<?= Url::to([$current_holder->curriculum_attachment]) ?>">
                                <span class="badge rounded-pill badge-secondary">Details >></span>
                            </a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($current_holder->remark) ?> 
                    </td>
                    <td>
                        <?= Html::a(
                            '<i class="fa fa-pencil"></i>', 
                            ['amto-curr-holder/update', 'id' => $current_holder->id], 
                            ['title' => 'Update', 'class' => 'btn btn-sm btn-primary']
                        ) ?>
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

<script>

    function showUpdateFormModal() {
        var myModal = new bootstrap.Modal(document.getElementById('updateFormModal'));
        myModal.show();
    }


</script>
