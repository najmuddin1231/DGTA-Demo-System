<?php

/** @var yii\web\View $this */
use yii\helpers\Url;


$this->title = 'Reservation List';
?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
            <h4><?= $this->title ?></h4>
                <button class="btn btn-outline-primary" onclick="window.location.href='<?= Url::to(['booking-room/create']) ?>';">Add Reservation<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="card-body">
        <div class="table-responsive theme-scrollbar">
            <table class="display" id="basic-1">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Reserved By</th>
                    <th>Room</th>
                    <th>Reservation Date</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1; // Initialize counter
                    foreach ($bookingList as $booking): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $booking->bookedBy->name ?></td>
                    <td><?= $booking->room_name ?></td>
                    <td><?= $booking->booking_date ?></td>
                    <td class="text-success"><?= $booking->start_time ?></td>
                    <td class="text-danger"><?= $booking->end_time ?></td>
                    <td>
                        <a href="<?= Url::to(['booking-room/update', 'id' => $booking->id]) ?>" class="btn btn-sm btn-warning me-1" title="Edit">
                            <i class="fa fa-pencil"></i>
                        </a>
                        <a href="<?= Url::to(['booking-room/delete', 'id' => $booking->id]) ?>" 
                        class="btn btn-sm btn-danger" 
                        title="Delete" 
                        onclick="return confirm('Are you sure you want to delete this reservation?');">
                            <i class="fa fa-trash"></i>
                        </a>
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