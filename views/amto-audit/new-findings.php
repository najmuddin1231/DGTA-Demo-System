<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="card" id="editCard">
    <div class="card-header bg-secondary">
        <div class="d-flex justify-content-between align-items-center">
            <div>PART 4: FINDINGS REGARDING MSTAR 147 COMPLIANCE STATUS</div>
        </div>
    </div>
    <div class="card-body p-5">
        <div class="row my-4">
            <div class="col-4">Part 2 or 3 ref.</div>
            <div class="col-8">
                <input type="text" class="form-control">
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">Description</div>
            <div class="col-8">
                <textarea class="form-control"></textarea>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">Audit reference(s) findings</div>
            <div class="col-8">
                <textarea class="form-control"></textarea>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">CAR Category / Level</div>
            <div class="col-8">
                <select class="form-control">
                    <option>-</option>
                    <option>Level 2</option>
                </select>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">Correction Action Request:</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Due</div>
            <div class="col-8">
                <input type="text" class="form-control">
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Closed</div>
            <div class="col-8">
                <input type="text" class="form-control">
            </div>
        </div>

        <div class="row my-4">
            <div class="col-4">Reference</div>
            <div class="col-8"><input type="file" class="form-control"></div>
        </div>

        <div class="row my-4">
            <div class="col-4">DGTA Auditor Signature</div>
            <div class="col-8">
                <input type="text" class="form-control" placeholder="Staff ID:">
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary">Submit</button>
        </div>
    </div>
</div>