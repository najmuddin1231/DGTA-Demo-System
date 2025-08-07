<?php

use yii\helpers\Url;

use yii\helpers\VarDumper;

Yii::info('Fetched buletins: ' . VarDumper::dumpAsString($bug_reports), __METHOD__);

?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
            <h4>Bug Report List</h4>
                <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['bug-report/create']) ?>';">Create Report<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                <th>Title</th>
                <th>By</th>
                <th>Date Posted</th>
                <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($bug_reports as $bug_report): ?>
                <tr>
                    <td>
                        <a href="<?= Url::to(['bug-report/update', 'id' => $bug_report->report_id]) ?>">
                            <?= htmlspecialchars($bug_report->title) ?>
                        </a>
                    </td>
                    <td>
                        <?= htmlspecialchars($bug_report->user->name) ?> 
                    </td>
                    <td>
                        <?= date('d M Y', strtotime($bug_report->created_at ?? '')) ?>
                    </td>
                    <td>
                        <?php
                        $status = htmlspecialchars($bug_report->status);
                        $badgeClass = '';

                        switch ($status) {
                            case 'Open':
                                $badgeClass = 'badge bg-danger'; // Red
                                break;
                            case 'In Progress':
                                $badgeClass = 'badge bg-warning text-dark'; // Yellow with dark text
                                break;
                            case 'Closed':
                                $badgeClass = 'badge bg-success'; // Green
                                break;
                            default:
                                $badgeClass = 'badge bg-secondary'; // Default gray
                                break;
                        }
                        ?>
                        <span class="<?= $badgeClass ?>"><?= $status ?></span>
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