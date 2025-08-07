<?php

use yii\helpers\Html;
use yii\helpers\Json;

/** @var array $events */
/** @var yii\web\View $this */
/** @var app\models\Calendar $model */
/** @var array $calendarEvents */
?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<div class="card">
  <div class="card-header card-no-border pb-0">
    <div class="header-top">
      <h4>Calendar</h4>
      <div class="dropdown icon-dropdown">
        <button class="btn dropdown-toggle" id="userdropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown"><a class="dropdown-item" href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
      </div>
    </div>
  </div>
  <div class="card-body p-4">
    <div id='calendar'></div>
    <div class="col-12 mt-3">
      <?= Html::a('Full Calendar', ['calendar/index'], [
        'class' => 'btn btn-primary btn-block w-100'
      ]) ?>
    </div>
  </div>
</div>

<?= $this->render('modal') ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const allEvents = <?= Json::encode($events) ?>;
    console.log("Loaded Events:", allEvents); // for debug

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      events: allEvents,
      // eventTimeFormat: {
      //   hour: '2-digit',
      //   minute: '2-digit',
      //   hour12: false
      // },
      displayEventTime: false,
      headerToolbar: {
        left: 'prev,next today',
        right: 'title'
      },
      height: 'auto'
    });

    calendar.render();

    calendar.setOption('eventClick', handleEventClick);

    function handleEventClick(info) {
      const event = info.event;

      // Format values
      const title = event.title;
      const location = event.extendedProps.location || 'No location';
      const typeCode = event.extendedProps.type || 'No type';
      const eligibilityCode = event.extendedProps.eligibility || 'No eligibility info';

      const typeMap = {
        'ED': 'Event Date',
        'PH': 'Public Holiday',
      };

      const eligibilityMap = {
        'AMP': 'All Military Personnel',
        'CO': 'Commissioned Officers',
        'NCO': 'Non-Commissioned Officers',
        'SOF': 'Special Operation Forces',
        'TEU': 'Technical & Engineering Units',
      };

      const type = typeMap[typeCode] || typeCode;
      const eligibility = eligibilityMap[eligibilityCode] || eligibilityCode;

      const startDate = new Date(event.start);
      const endDate = event.end ? new Date(event.end) : null;

      const formatDate = (date) => {
        return date.toLocaleDateString('en-GB', {
          day: '2-digit',
          month: 'short',
          year: 'numeric'
        });
      };

      const formatTime = (date) => {
        return date.toLocaleTimeString('en-GB', {
          hour: '2-digit',
          minute: '2-digit'
        });
      };

      // Set modal values
      document.getElementById('editEventName').value = title;
      document.getElementById('editLocation').value = location;
      document.getElementById('editType').value = type;
      document.getElementById('editEligibility').value = eligibility;
      document.getElementById('editDate').value = formatDate(startDate);
      document.getElementById('editStartTime').value = formatTime(startDate);
      document.getElementById('editEndTime').value = endDate ? formatTime(endDate) : '—';
      // ✅ Show modal
      const modal = new bootstrap.Modal(document.getElementById('editEventModal'));
      modal.show();
    }
  });
</script>