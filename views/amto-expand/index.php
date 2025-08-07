<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>


<!-- Zero Configuration  Starts-->
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>AMTO Expand / Changes</h4>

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
                <th>Formal Instrument</th>
                <th>Sponsor Letter</th>
                <th>Form 4</th>
                <th>Form 12</th>
                <th>MTOE</th>
                <th>Curriculum</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <tr>
                <td>1</td>
                <td>C130H Aircraft System School (20 SQN)</td>
                <td>State Aircraft Operator</td>
                <td><span class="badge rounded-pill bg-dark">Inapplicable</span></td>
                <td><span class="badge rounded-pill bg-info">Optional</span></td>
                <td>
                    <a href="<?= Yii::getAlias('@web/documents/TAQR/form-4.pdf') ?>" target="_blank">  
                      <span class="badge rounded-pill bg-success">Complete</span>
                    </a>
                </td>
                <td>
                    <a href="<?= Yii::getAlias('@web/documents/TAQR/form-12.pdf') ?>" target="_blank">  
                      <span class="badge rounded-pill bg-success">Complete</span>
                    </a>
                  </td>
                <td>                            
                  <a href="<?= Url::to(['mtoe-complete']) ?>">
                    <span class="badge rounded-pill badge-success">Complete</span>
                  </a>
                </td>
                <td>                            
                  <a href="<?= Url::to(['curriculum-ps2-rework']) ?>">
                    <span class="badge rounded-pill badge-primary">PS2-Rework</span>
                  </a>
                </td>
                <td>
                    <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                    <?= Html::a(
                        '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',

                    ) ?>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>Aviation Design Centre Sdn Bhd</td>
                <td>Commercial Industry</td>
                <td><span class="badge rounded-pill bg-info">Optional</span></td>
                <td><span class="badge rounded-pill bg-danger">Incomplete</span></td>
                <td>
                    <a href="<?= Yii::getAlias('@web/documents/TAQR/form-4.pdf') ?>" target="_blank">  
                      <span class="badge rounded-pill bg-success">Complete</span>
                    </a>
                </td>
                <td>
                    <a href="<?= Yii::getAlias('@web/documents/TAQR/form-12.pdf') ?>" target="_blank">  
                      <span class="badge rounded-pill bg-success">Complete</span>
                    </a>
                </td>
                <td>                            
                  <a href="<?= Url::to(['applicant-pending']) ?>">
                    <span class="badge rounded-pill" style="background-color: #ffc107;">
                        Applicant-pending
                    </span>
                  </a>
                </td>
                <td>
                  <a href="<?= Url::to(['curriculum-ps1-pending']) ?>">
                    <span class="badge rounded-pill badge-secondary">PS1-Pending</span>
                  </a>
                </td>
                <td>
                    <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                    <?= Html::a(
                        '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',

                    ) ?>
                </td>
              </tr>
            <?php
              $no = 1;
              foreach($amto_expands as $amto_expand):
            ?>
                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($amto_expand->org_name) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($amto_expand->org_type) ?>
                    </td>

                    <td>
                      <?php if (!empty($amto_expand->formal_instrument)): ?>
                          <a href="<?= Yii::getAlias('@web') . '/' . $amto_expand->formal_instrument ?>" target="_blank">
                              <span class="badge rounded-pill badge-success">Complete</span>
                          </a>
                          <?php else: ?>
                            <a href="<?= Url::to(['update-document','type' => 'formal_instrument', 'id' => $amto_expand->id]) ?>">
                              <span class="badge rounded-pill badge-danger">Incomplete</span>
                            </a>
                          <?php endif; ?>
                    </td>

                    <td>
                      <?php if(!empty($amto_expand->sponsor_letter)):?>
                        <a href="<?= Yii::getAlias('@web') . '/' . $amto_expand->sponsor_letter ?>" target="_blank">
                          <span class="badge rounded-pill badge-success">Complete</span>
                        </a>
                      <?php else: ?>
                        <a href="<?= Url::to(['update-document','type' => 'sponsor_letter', 'id' => $amto_expand->id]) ?>">
                          <span class="badge rounded-pill badge-danger">Incomplete</span>
                        </a>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if(!empty($amto_expand->form_4)):?>
                        <a href="<?= Yii::getAlias('@web') . '/' . $amto_expand->form_4 ?>" target="_blank">
                              <span class="badge rounded-pill badge-success">Complete</span>
                        </a>
                      <?php else: ?>
                        <a href="<?= Url::to(['update-document','type' => 'form_4', 'id' => $amto_expand->id]) ?>">
                          <span class="badge rounded-pill badge-danger">Incomplete</span>
                        </a>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if(!empty($amto_expand->form_12)):?>
                        <a href="<?= Yii::getAlias('@web') . '/' . $amto_expand->form_12 ?>" target="_blank">
                              <span class="badge rounded-pill badge-success">Complete</span>
                        </a>
                      <?php else: ?>
                        <a href="<?= Url::to(['update-document','type' => 'form_12', 'id' => $amto_expand->id]) ?>">
                          <span class="badge rounded-pill badge-danger">Incomplete</span>
                        </a>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if($amto_expand->mtoe_status === 1):?>
                        <a href=" " target="_blank">
                              <span class="badge rounded-pill badge-success">Complete</span>
                        </a>
                      <?php else: ?>
                        <a href="<?= Url::to(['mtoe'])?>">
                          <span class="badge rounded-pill badge-danger">Incomplete</span>
                        </a>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if($amto_expand->curriculum_status === 1):?>
                        <a href=" " target="_blank">
                              <span class="badge rounded-pill badge-success">Complete</span>
                        </a>
                      <?php else: ?>
                        <a href="<?= Url::to(['curriculum'])?>">
                          <span class="badge rounded-pill badge-danger">Incomplete</span>
                        </a>
                      <?php endif; ?>
                    </td>

                    <td>
                      <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                      <?= Html::a(
                          '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',
                          ['delete', 'id' => $amto_expand->id],
                          [
                              'data' => [
                                  'confirm' => 'Are you sure you want to delete this applicant?',
                                  'method' => 'post',
                              ],
                              'style' => 'cursor: pointer;',
                              'title' => 'Delete',
                              'encode' => false, // Important: This allows HTML tags (the icon) to render properly
                          ]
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
