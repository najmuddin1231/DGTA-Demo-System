<?php

use yii\helpers\Url;
use yii\web\View;

?>

<?php
  $this->registerCssFile('@web/theme/assets/booking-assets/css/style.css');

  $this->registerJsFile('@web/theme/assets/booking-assets/js/util.js', [
      'position' => View::POS_END, // Makes sure the JS is loaded before closing body tag
  ]);
  $this->registerJsFile('@web/theme/assets/booking-assets/js/main.js', [
      'position' => View::POS_END, // Makes sure the JS is loaded before closing body tag
  ]);
  ?>
<script>
  const meetingBookings = <?= json_encode($meetingBookings, JSON_PRETTY_PRINT) ?>;
  const discussionBookings = <?= json_encode($discussionBookings, JSON_PRETTY_PRINT) ?>;
  const lobbyBookings = <?= json_encode($lobbyBookings, JSON_PRETTY_PRINT) ?>;

  console.log("Meeting Bookings:", meetingBookings);
  console.log("Discussion Bookings:", discussionBookings);
  console.log("Lobby Bookings:", lobbyBookings);
</script>


<script>document.getElementsByTagName("html")[0].className += " js";</script>

<div class="col-12 px-3 py-2">
  <div class='card'>
    <div class="card-header">
    <div class="d-flex justify-content-between">
      <h5>Room Reservation Schedule</h5>
      <div>
        <button class="btn btn-outline-primary" onclick="window.location.href='<?= Url::to(['create'])?>';">Add Reservation<i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
        <button class="btn btn-outline-secondary" onclick="window.location.href='<?= Url::to(['list'])?>';">Booking List<i class="fa fa-list ms-2" aria-hidden="true"></i></button>
      </div>
    </div>
    </div>
    <div class="card-body p-5">
      <form method="get">
        <div class="row">
          <label class="col-4 control-label">Reservation Date</label>
          <div class="col-8">
            <input class="form-control" type="date" name="start-date" id="start-date"
                  value="<?= htmlspecialchars($selectedDate) ?>"> 
          </div>

          <div class="col-12 text-end mt-3">
            <button class="btn btn-primary" type="submit">
              Filter Date <i class="fa fa-search ms-2" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </form>
    </div>      
  </div>

  <div class="card mt-3">
    <div class="card-header">
      <h5>Booking List on <?= Yii::$app->formatter->asDate($selectedDate ?? date('Y-m-d'), 'php:d-m-Y') ?></h5>
    </div>
    <div class="card-body p-5">
      <div class="cd-schedule cd-schedule--loading margin-top-lg margin-bottom-lg js-cd-schedule">
        <div class="cd-schedule__timeline">
          <ul>
            <li><span>08:00</span></li>
            <li><span>08:30</span></l>
            <li><span>09:00</span></li>
            <li><span>09:30</span></li>
            <li><span>10:00</span></li>
            <li><span>10:30</span></li>
            <li><span>11:00</span></li>
            <li><span>11:30</span></li>
            <li><span>12:00</span></li>
            <li><span>12:30</span></li>
            <li><span>13:00</span></li>
            <li><span>13:30</span></li>
            <li><span>14:00</span></li>
            <li><span>14:30</span></li>
            <li><span>15:00</span></li>
            <li><span>15:30</span></li>
            <li><span>16:00</span></li>
            <li><span>16:30</span></li>
            <li><span>17:00</span></li>
          </ul>
        </div> <!-- .cd-schedule__timeline -->
      
        <div class="cd-schedule__events">
          <ul>
            <li class="cd-schedule__group">
              <div class="cd-schedule__top-info"><span><strong>MEETING ROOM</strong></span></div>
      
              <ul>
                <?php foreach ($meetingBookings as $booking): ?>
                <?php $randomEventId = rand(1, 4); ?>
                <li class="cd-schedule__event">
                  <a data-start="<?= date('H:i', strtotime($booking->start_time)) ?>" data-end="<?= date('H:i', strtotime($booking->end_time)) ?>" data-content="event-abs-circuit" data-event="event-<?= $randomEventId ?>" href="#0">
                    <em class="cd-schedule__name"><strong><?= htmlspecialchars($booking->bookedBy->name) ?></strong></em>
                    <em class="cd-schedule__name"><?= htmlspecialchars($booking->purpose) ?></em>
                  </a>
                </li>
                <?php endforeach; ?>
              </ul>
            </li>
      
            <li class="cd-schedule__group">
              <div class="cd-schedule__top-info"><span><strong>DISCUSSION ROOM</strong></span></div>
      
              <ul>
                  <?php foreach ($discussionBookings as $booking): ?>
                    <?php $randomEventId = rand(1, 4); ?>
                    <li class="cd-schedule__event">
                      <a data-start="<?= date('H:i', strtotime($booking->start_time)) ?>" data-end="<?= date('H:i', strtotime($booking->end_time)) ?>" data-content="event-abs-circuit" data-event="event-<?= $randomEventId ?>" href="#0">
                        <em class="cd-schedule__name"><strong><?= htmlspecialchars($booking->bookedBy->name) ?></strong></em>
                        <em class="cd-schedule__name"><?= htmlspecialchars($booking->purpose) ?></em>
                      </a>
                    </li>
                <?php endforeach; ?>
              </ul>
            </li>
      
            <li class="cd-schedule__group">
              <div class="cd-schedule__top-info"><span><strong>LOBBY</strong></span></div>
      
              <ul>
                  <?php foreach ($lobbyBookings as $booking): ?>
                  
                  <li class="cd-schedule__event">
                    <a data-start="<?= date('H:i', strtotime($booking->start_time)) ?>" data-end="<?= date('H:i', strtotime($booking->end_time)) ?>" data-content="event-abs-circuit" data-event="event-<?= $randomEventId ?>" href="#0">
                      <em class="cd-schedule__name"><strong><?= htmlspecialchars($booking->bookedBy->name) ?></strong></em>
                      <em class="cd-schedule__name"><?= htmlspecialchars($booking->purpose) ?></em>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
      
          </ul>
        </div>
      
        <div class="cd-schedule-modal">
          <header class="cd-schedule-modal__header">
            <div class="cd-schedule-modal__content">
              <span class="cd-schedule-modal__date"></span>
              <h3 class="cd-schedule-modal__name"></h3>
            </div>
      
            <div class="cd-schedule-modal__header-bg"></div>
          </header>
      
          <div class="cd-schedule-modal__body">
            <div class="cd-schedule-modal__event-info"></div>
            <div class="cd-schedule-modal__body-bg"></div>
          </div>
      
          <a href="#0" class="cd-schedule-modal__close text-replace">Close</a>
        </div>
      
        <div class="cd-schedule__cover-layer"></div>
      </div> <!-- .cd-schedule -->
    </div>
  </div>
</div>