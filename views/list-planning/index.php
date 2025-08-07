<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'List Planning';
?>

<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4><?= $this->title ?></h4>
                <?= Html::a(
                    'Create Event <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i>',
                    ['calendar/create', 'returnUrl' => Url::current()],
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Eligibility</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event): ?>
                            <?php
                            $startDate = Yii::$app->formatter->asDate($event->start_datetime, 'php:d M Y');
                            $endDate = Yii::$app->formatter->asDate($event->end_datetime, 'php:d M Y');

                            $startTime = Yii::$app->formatter->asTime($event->start_datetime, 'php:H:i');
                            $endTime = Yii::$app->formatter->asTime($event->end_datetime, 'php:H:i');
                            ?>
                            <tr>
                                <td><?= Html::encode($event->title) ?></td>
                                <td><?= Html::encode($event->location) ?></td>
                                <td><?= Html::encode($event->typeLabel) ?></td>
                                <td><?= Html::encode($event->eligibilityLabel) ?></td>
                                <td><?= $startDate ?> - <?= $endDate ?></td>
                                <td>
                                    <?= Html::a(
                                        '<i class="fa fa-pencil text-warning me-3"></i>',
                                        ['calendar/update', 'id' => $event->id, 'returnUrl' => Url::current()],
                                        ['title' => 'Edit']
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-trash text-danger"></i>',
                                        ['calendar/delete', 'id' => $event->id, 'returnUrl' => Url::current()],
                                        [
                                            'title' => 'Delete',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this event?',
                                                'method' => 'post',
                                            ],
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