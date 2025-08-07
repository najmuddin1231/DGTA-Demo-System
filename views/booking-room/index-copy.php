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
      <div class="row">
        <label class="col-4 control-label">Reservation Date</label>
        <div class="col-8">
          <input class="form-control" type="date" value="25/5/2025" name="start-date" id="start-date"> 
        </div>

        <div class="col-12 text-end mt-3">
          <button class="btn btn-primary">Filter Date<i class="fa fa-search ms-2" aria-hidden="true"></i></button>
        </div>

      </div>
    </div>      
  </div>

  <div class="card mt-3">
    <div class="card-header">
      <h5>Booking List on 12-1-2024</h5>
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
                <li class="cd-schedule__event">
                  <a data-start="09:30" data-end="12:30" data-content="event-abs-circuit" data-event="event-1" href="#0">
                    <em class="cd-schedule__name"><strong>PW II Mohd Hazwan Bin Rahmat</strong></em>
                    <em class="cd-schedule__name">BoSTA - CoA</em>
                  </a>
                </li>
      
                <li class="cd-schedule__event">
                  <a data-start="14:00" data-end="16:15"  data-content="event-yoga-1" data-event="event-3" href="#0">
                    <em class="cd-schedule__name"><strong>PW II Mohd Hazwan Bin Rahmat</strong></em>  
                    <em class="cd-schedule__name">BoSTA - OA</em>
                  </a>
                </li>
              </ul>
            </li>
      
            <li class="cd-schedule__group">
              <div class="cd-schedule__top-info"><span><strong>DISCUSSION ROOM</strong></span></div>
      
              <ul>
                <li class="cd-schedule__event">
                  <a data-start="10:00" data-end="11:00"  data-content="event-rowing-workout" data-event="event-2" href="#0">
                    <em class="cd-schedule__name"><strong>PW U II Suresh A/L Murugasu</strong></em>  
                    <em class="cd-schedule__name">Pra Airworthiness Board (AB)</em>
                  </a>
                </li>
      
                <li class="cd-schedule__event">
                  <a data-start="11:30" data-end="13:00"  data-content="event-restorative-yoga" data-event="event-4" href="#0">
                    <em class="cd-schedule__name"><strong>Mej Mohd Azlan Bin Hashimi</strong></em>  
                    <em class="cd-schedule__name">Mesyuarat LSTA-BIPKT</em>
                  </a>
                </li>
      
                <li class="cd-schedule__event">
                  <a data-start="13:30" data-end="15:00" data-content="event-abs-circuit" data-event="event-1" href="#0">
                    <em class="cd-schedule__name"><strong>PW II Mohd Hazwan Bin Rahmat</strong></em>  
                    <em class="cd-schedule__name">Standard Meeting </em>
                  </a>
                </li>
      
                <li class="cd-schedule__event">
                  <a data-start="15:45" data-end="16:45"  data-content="event-yoga-1" data-event="event-3" href="#0">
                    <em class="cd-schedule__name"><strong>PW U II Suresh A/L Murugasu</strong></em>  
                    <em class="cd-schedule__name">Video Conference bersama pihak Airbus</em>
                  </a>
                </li>
              </ul>
            </li>
      
            <li class="cd-schedule__group">
              <div class="cd-schedule__top-info"><span><strong>LOBBY</strong></span></div>
      
              <ul>
                <li class="cd-schedule__event">
                  <a data-start="09:00" data-end="10:15" data-content="event-restorative-yoga" data-event="event-4" href="#0">
                    <em class="cd-schedule__name"><strong>PW II Mohd Hazwan Bin Rahmat</strong></em>
                    <em class="cd-schedule__name">Forum KP DGTA</em>
                  </a>
                </li>
      
                <li class="cd-schedule__event">
                  <a data-start="13:45" data-end="15:00" data-content="event-yoga-1" data-event="event-3" href="#0">
                    <em class="cd-schedule__name"><strong>Mej Wan Nurdiana binti Wan Yusoff</strong></em>
                    <em class="cd-schedule__name">In House Training</em>
                  </a>
                </li>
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