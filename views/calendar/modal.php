<?php

use yii\helpers\Html;
use yii\helpers\Url;

$currentUserId = Yii::$app->user->identity->id;
?>

<!-- Edit Event Modal -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Event Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editEventForm">
          <input type="hidden" id="editEventId">

          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" id="editEventName" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" class="form-control" id="editLocation" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" class="form-control" id="editType" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Eligibility</label>
            <input type="text" class="form-control" id="editEligibility" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="text" class="form-control" id="editDate" readonly>
          </div>

          <div class="row">
            <div class="col">
              <label class="form-label">Start Time</label>
              <input type="text" class="form-control" id="editStartTime" readonly>
            </div>
            <div class="col">
              <label class="form-label">End Time</label>
              <input type="text" class="form-control" id="editEndTime" readonly>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer d-flex justify-content-end gap-2">
          <!-- You can show this conditionally if needed -->
          <button type="button" class="btn btn-primary" id="updateEventButton">Update</button>
          <button type="button" class="btn btn-danger" id="deleteEventButton">Delete</button>
      </div>

    </div>
  </div>
</div>
