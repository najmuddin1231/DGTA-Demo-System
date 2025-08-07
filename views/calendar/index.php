<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
?>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<div class="col-sm-12">
    <div class="row">
        <!-- Filter Card (Right Side, Now on the Left) -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h5>Filter Events</h5>
                        <span>Select leave types</span>
                    </div>
                </div>
                <div class="card-body">
                    <label class="filter-box filter-audit">
                        <input type="checkbox" class="filter-checkbox" data-id="AUD" checked>
                        Audit Date
                    </label>
                    <label class="filter-box filter-pending">
                        <input type="checkbox" class="filter-checkbox" data-id="ED" checked>
                        Event Date
                    </label>
                    <hr>
                    <label class="filter-box filter-annual">
                        <input type="checkbox" class="filter-checkbox" data-id="AL">
                        Annual Leave
                    </label>
                    <label class="filter-box filter-medical">
                        <input type="checkbox" class="filter-checkbox" data-id="MC">
                        Medical Leave
                    </label>
                    <label class="filter-box filter-lieu">
                        <input type="checkbox" class="filter-checkbox" data-id="IL">
                        Leave In Lieu
                    </label>
                    <hr>
                    <label class="filter-box filter-holiday">
                        <input type="checkbox" class="filter-checkbox" data-id="PH" checked>
                        Public Holiday
                    </label>
                </div>
            </div>
        </div>

        <!-- Calendar Card (Left Side, Now on the Right) -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4>Calendar</h4>
                        <?= Html::a(
                            'Create Event <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i>',
                            ['calendar/create', 'returnUrl' => Url::current()],
                            ['class' => 'btn btn-primary']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include the modal from separate file -->
<?= $this->render('modal') ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const allEvents = <?= Json::encode($events) ?>;
        const calendarEl = document.getElementById('calendar');

        const currentUserId = <?= Yii::$app->user->id ?>;
        const userLevel = "<?= Yii::$app->user->identity->level ?>";

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            events: allEvents,
            displayEventTime: false,
            // eventTimeFormat: {
            //     hour: '2-digit',
            //     minute: '2-digit',
            //     hour12: false
            // },
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            dayMaxEventRows: true, // Enables the "+X more" feature
            views: {
                dayGridMonth: {
                    dayMaxEventRows: 2 // Limits events per day (Adjust as needed)
                }
            },
            eventClick: function(info) {
                // Format date and time
                const location = info.event.extendedProps.location || 'No location';
                const typeCode = info.event.extendedProps.type || 'No type';
                const eligibilityCode = info.event.extendedProps.eligibility || 'No eligibility info';

                const typeMap = {
                    'ED': 'Event Date',
                    'PH': 'Public Holiday',
                }

                const type = typeMap[typeCode] || typeCode;

                const eligibilityMap = {
                    'AMP': 'All Military Personnel',
                    'CO': 'Commissioned Officers',
                    'NCO': 'Non-Commissioned Officers',
                    'SOF': 'Special Operation Forces',
                    'TEU': 'Technical & Engineering Units',
                };

                const eligibility = eligibilityMap[eligibilityCode] || eligibilityCode;

                const startDate = new Date(info.event.start);
                const endDate = info.event.end ? new Date(info.event.end) : null;

                // Helper function to format a date like "13 Mar 2025"
                const formatDate = (date) => {
                    return date.toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
                };

                // If start and end date are different, show a range
                let dateStr = formatDate(startDate);
                if (endDate && formatDate(startDate) !== formatDate(endDate)) {
                    dateStr = `${formatDate(startDate)} - ${formatDate(endDate)}`;
                }

                const startTime = startDate.toLocaleTimeString('en-GB', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                const endTime = info.event.end ?
                    new Date(info.event.end).toLocaleTimeString('en-GB', {
                        hour: '2-digit',
                        minute: '2-digit'
                    }) :
                    '—';

                document.getElementById('editEventName').value = info.event.title;
                document.getElementById('editLocation').value = location;
                document.getElementById('editType').value = type;
                document.getElementById('editEligibility').value = eligibility;
                document.getElementById('editDate').value = dateStr;
                document.getElementById('editStartTime').value = startTime;
                document.getElementById('editEndTime').value = endTime;

                const editModal = new bootstrap.Modal(document.getElementById('editEventModal'));
                editModal.show();

                const isAdmin = (userLevel === 'Admin' || userLevel === 'Superadmin');
                const isOwner = info.event.extendedProps.user_id == currentUserId;

                const eventId = info.event.id;

                const updateUrl = "<?= \yii\helpers\Url::to(['update']) ?>?id=" + eventId;
                const updateBtn = document.getElementById('updateEventButton');

                const deleteBtn = document.getElementById('deleteEventButton');
                const deleteUrl = "<?= \yii\helpers\Url::to(['delete']) ?>?id=" + eventId;

                if (isAdmin || isOwner) {
                    updateBtn.style.display = 'inline-block';
                    updateBtn.onclick = () => {
                        window.location.href = updateUrl;
                    };

                    // For delete button
                    deleteBtn.style.display = 'inline-block';
                    deleteBtn.onclick = () => {
                        // Simulate Yii2 Html::a with data-method and data-confirm
                        const tempLink = document.createElement('a');
                        tempLink.href = deleteUrl;
                        tempLink.dataset.method = 'post';
                        tempLink.dataset.confirm = 'Are you sure you want to delete this event?';
                        document.body.appendChild(tempLink);
                        tempLink.click();
                    };
                } else {
                    updateBtn.style.display = 'none';
                    deleteBtn.style.display = 'none';
                }
            }
        });

        calendar.render();

        filterEvents();

        document.querySelectorAll('.filter-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                filterEvents();
            });
        });

        function filterEvents() {
            const selectedTypes = [];
            document.querySelectorAll('.filter-checkbox:checked').forEach(function(cb) {
                selectedTypes.push(cb.getAttribute('data-id'));
            });

            const filtered = allEvents.filter(function(event) {
                return selectedTypes.includes(event.type);
            });

            calendar.removeAllEvents();
            calendar.addEventSource(filtered);
        }
    });
</script>