<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>   
    
<div class="card">
  <div class="card-header card-no-border pb-0">
    <div class="header-top">
      <h4>Buletins</h4>
      <div class="dropdown icon-dropdown">
        <button class="btn dropdown-toggle" id="userdropdown1" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown1"><a class="dropdown-item" href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
      </div>
    </div>
  </div>
  <div class="card-body pt-0 assignments-table px-0">
    <div class="table-responsive theme-scrollbar">
      <table class="table display" id="assignments-table" style="width:100%">
        <thead>
          <tr>
          <th>Title</th>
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
                    <?= date('d M Y', strtotime($buletin->created_at ?? '')) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="px-4 mt-3">
      <?= Html::a('View All', ['buletin/index'], [
            'class' => 'btn btn-primary col-12'
      ]) ?>
    </div>
  </div>
</div>