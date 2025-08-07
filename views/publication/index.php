<?php

/** @var yii\web\View $this */
use yii\helpers\Url;

$this->title = 'Publication';
?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
            <h4><?= $this->title . ' (' . htmlspecialchars($type) . ')' ?></h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['publication/create']) ?>';">New <?= $this->title ?><i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                <th>No.</th>
                <th>Title</th>
                <!-- <th>Department</th> -->
                <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1;
                foreach ($publications as $publication): 
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <a href="<?= Url::to(['publication/view', 'id' => $publication->id]) ?>">
                        <?= htmlspecialchars($publication->title) ?>
                    </a>
                </td>
                <!-- <td>
                    
                    // htmlspecialchars($publication->department->code)
                     
                </td> -->
                <td>
                    <?= date('d M Y', strtotime($publication->date)) ?> 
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