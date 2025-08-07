<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="row">
    <div class="col-9">
        <!--1st row-->
        <div class="row">
            <div class="col-12">
                <div class="card" id="admin-1">
                    <div class="card-header" style="background-color:rgb(244, 224, 8); color: white;">
                        Admin - Applicant Documents
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Attachment</p></div>
                            <div class="col-8">
                                <input type="file" class="form-control">
                            </div>
                        </div>

                        <div class="text-end">
                            <?= Html::button('Submit', ['class' => 'btn btn-primary', 'id' => 'submitAdmin']) ?>
                        </div>
                    </div>
                </div>

                <div class="card" style="display:none;" id="admin-2">
                    <div class="card-header" style="background-color:rgb(244, 224, 8); color: white;">
                        Admin - Applicant Documents
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Attachment</p></div>
                            <div class="col-8">
                                <a href="path/to/document.pdf" target="_blank">View Document</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--ps2 document review form-->
        <div class="row">
            <div class="col-12">
                <div class="card" id="docReview"  style="display: none;">
                    <div class="card-header bg-primary">
                        PS 2 - Document Review
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radio" id="radio1" value="approve">
                                        <label class="form-check-label" for="radio1">Approve</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radio" id="radio2" value="resubmit">
                                        <label class="form-check-label" for="radio2">Resubmit</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="type_of_audit">IC No</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                                </div>
                            </div>

                            <div class="text-end">
                                <?= Html::button('Submit', ['class' => 'btn btn-primary', 'id' => 'submitDocReview']) ?>
                            </div>
                    </div>
                </div>

                <div class="card" id="docReview2"  style="display: none;">
                    <div class="card-header bg-primary">
                        PS 2 - Document Review
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <p class="text-danger">Resubmit</p>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-12">
                                    <table class="table table-bordered text-center">
                                        <thead class="bg-light">
                                        <tr>
                                            <th scope="col"><b>Name & Signature</b></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                            <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                            <p>Mej Mohd Azlan bin Hashimi</p>
                                            <p>PS 2 CES</p>
                                            <p>12 February 2025</p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>

                <div class="card" id="docReview3"  style="display: none;">
                    <div class="card-header bg-primary">
                        PS 2 - Document Review
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <p class="text-success">Approve</p>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-12">
                                    <table class="table table-bordered text-center">
                                        <thead class="bg-light">
                                        <tr>
                                            <th scope="col"><b>Name & Signature</b></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                            <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                            <p>Mej Mohd Azlan bin Hashimi</p>
                                            <p>PS 2 CES</p>
                                            <p>12 February 2025</p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <!--admin resubmit-->
        <div class="row">
            <div class="col-12">
                <div class="card" style="display:none;" id="admin-3">
                    <div class="card-header" style="background-color:rgb(244, 224, 8); color: white;">
                        Admin - Applicant Documents (Resubmit)
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Attachment</p></div>
                            <div class="col-8">
                                <input type="file" class="form-control">
                            </div>
                        </div>

                        <div class="text-end">
                            <?= Html::button('Submit', ['class' => 'btn btn-primary', 'id' => 'submitAdmin3']) ?>
                        </div>
                    </div>
                </div>

                <div class="card" style="display:none;" id="admin-4">
                    <div class="card-header" style="background-color:rgb(244, 224, 8); color: white;">
                        Admin - Applicant Documents (Resbumit)
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Attachment</p></div>
                            <div class="col-8">
                                <a href="path/to/document.pdf" target="_blank">View Document</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--ps2 resubmit review -->
        <div class="row">
            <div class="col-12">
                <div class="card" id="docReview4"  style="display: none;">
                    <div class="card-header bg-primary">
                        PS 2 - Document Review
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs2" id="radio1.3" value="approve">
                                        <label class="form-check-label" for="radio1.3">Approve</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs2" id="radio1.4" value="resubmit">
                                        <label class="form-check-label" for="radio1.4">Resubmit</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="type_of_audit">IC No</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                                </div>
                            </div>

                            <div class="text-end">
                                <?= Html::button('Submit', ['class' => 'btn btn-primary', 'id' => 'submitDocReview2']) ?>
                            </div>
                    </div>
                </div>

                <div class="card" id="docReview6"  style="display: none;">
                    <div class="card-header bg-primary">
                        PS 2 - Document Review
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <p class="text-success">Approve</p>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-12">
                                    <table class="table table-bordered text-center">
                                        <thead class="bg-light">
                                        <tr>
                                            <th scope="col"><b>Name & Signature</b></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                            <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                            <p>Mej Mohd Azlan bin Hashimi</p>
                                            <p>PS 2 CES</p>
                                            <p>12 February 2025</p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>

        <!--ps2 curriculum checklist-->
        <div class="row">
            <div class="col-12">
                <div class="card" id ="mtoe1" style="display:none;">
                <div>
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>PS2-Curriculum Desktop Audit Checklist</div>
                        </div>
                    </div>
                </div>
                <div class="card-body py-4 px-5">
                        <div>
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="type_of_audit">Type of Audit</label>
                                </div>
                                <div class="col-8">
                                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                                        <option>-</option>
                                        <option>Initial</option>
                                        <option>Revised</option>
                                        <option>New Scope</option>
                                        <option>Others</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="organisation_name">Organisation Name</label>
                                </div>
                                <div class="col-8">
                                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                                        <option>-</option>
                                        <option>Aerospace 1 Sdn Bhd</option>
                                        <option>Aerospace 2 Sdn Bhd</option>
                                        <option>Tentera Udara Diraja Malaysia</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="level_applied">Level Of Training</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="level_applied" name="level_applied" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="scope_applied">Scope Applied</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="equivalents_standard">Equivalents Training Standard</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="equivalents_standard">Course Title</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="equivalents_standard">Curriculum Control Number</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="equivalents_standard">Curriculum Revision Number</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="equivalents_standard">Main Customer</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="sponsor_letter">SAO Sponsor Letter</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="sponsor_letter" name="sponsor_letter" class="form-control">
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="gov_contract_number">Government of Malaysia Contract Number</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="gov_contract_number" name="gov_contract_number" class="form-control">
                                </div>
                            </div>
                            

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="gov_contract_number">Date Received</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="gov_contract_number" name="gov_contract_number" class="form-control">
                                </div>
                            </div>


                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="scope_applied">Course Objective</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-center text-align-center mb-4">
                            <h5>TABLE OF CONTENT</h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align: center;">a. Preface</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                    <label class="form-check-label" for="radio2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                    <label class="form-check-label" for="radio3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                    <label class="form-check-label" for="radio4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio5" type="radio" name="radio1" value="option5">
                                                    <label class="form-check-label" for="radio5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">b. List of Effective Pages</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio6" type="radio" name="radio2" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio6">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio7" type="radio" name="radio2" value="option2">
                                                    <label class="form-check-label" for="radio7">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio8" type="radio" name="radio2" value="option3">
                                                    <label class="form-check-label" for="radio8">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio9" type="radio" name="radio2" value="option4">
                                                    <label class="form-check-label" for="radio9">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio10" type="radio" name="radio2" value="option5">
                                                    <label class="form-check-label" for="radio10">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">c. Record of Revision</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio11" type="radio" name="radio3" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio11">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio12" type="radio" name="radio3" value="option2">
                                                    <label class="form-check-label" for="radio12">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio13" type="radio" name="radio3" value="option3">
                                                    <label class="form-check-label" for="radio13">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio14" type="radio" name="radio3" value="option4">
                                                    <label class="form-check-label" for="radio14">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio15" type="radio" name="radio3" value="option5">
                                                    <label class="form-check-label" for="radio15">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">D. Distribution List</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio11" type="radio" name="radioD1" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio11">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio12" type="radio" name="radioD2" value="option2">
                                                    <label class="form-check-label" for="radio12">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio13" type="radio" name="radioD3" value="option3">
                                                    <label class="form-check-label" for="radio13">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio14" type="radio" name="radioD4" value="option4">
                                                    <label class="form-check-label" for="radio14">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio15" type="radio" name="radioD5" value="option5">
                                                    <label class="form-check-label" for="radio15">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">e. Table of Contents</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio16" type="radio" name="radio4" value="option1" checked>
                                                    <label class="form-check-label" for="radio16">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio17" type="radio" name="radio4" value="option2">
                                                    <label class="form-check-label" for="radio17">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio18" type="radio" name="radio4" value="option3">
                                                    <label class="form-check-label" for="radio18">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio19" type="radio" name="radio4" value="option4">
                                                    <label class="form-check-label" for="radio19">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio20" type="radio" name="radio4" value="option5">
                                                    <label class="form-check-label" for="radio20">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">f. List of Abbreviations</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio21" type="radio" name="radio5" value="option1" checked>
                                                    <label class="form-check-label" for="radio21">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio22" type="radio" name="radio5" value="option2">
                                                    <label class="form-check-label" for="radio22">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio23" type="radio" name="radio5" value="option3">
                                                    <label class="form-check-label" for="radio23">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio24" type="radio" name="radio5" value="option4">
                                                    <label class="form-check-label" for="radio24">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio25" type="radio" name="radio5" value="option5">
                                                    <label class="form-check-label" for="radio25">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">g. Training Modules</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio21" type="radio" name="radio7" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio21">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio22" type="radio" name="radio7" value="option2">
                                                    <label class="form-check-label" for="radio22">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio23" type="radio" name="radio7" value="option3">
                                                    <label class="form-check-label" for="radio23">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio24" type="radio" name="radio7" value="option4">
                                                    <label class="form-check-label" for="radio24">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio25" type="radio" name="radio7" value="option5">
                                                    <label class="form-check-label" for="radio25">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">h. Training Specification</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio26" type="radio" name="radio8" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio26">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio27" type="radio" name="radio8" value="option2">
                                                    <label class="form-check-label" for="radio27">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio28" type="radio" name="radio8" value="option3">
                                                    <label class="form-check-label" for="radio28">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio29" type="radio" name="radio8" value="option4">
                                                    <label class="form-check-label" for="radio29">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio30" type="radio" name="radio8" value="option5">
                                                    <label class="form-check-label" for="radio30">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center;">i. Training Objectives</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio31" type="radio" name="radio9" value="option1" checked="true">
                                                    <label class="form-check-label" for="radio31">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio32" type="radio" name="radio9" value="option2">
                                                    <label class="form-check-label" for="radio32">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio33" type="radio" name="radio9" value="option3">
                                                    <label class="form-check-label" for="radio33">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio34" type="radio" name="radio9" value="option4">
                                                    <label class="form-check-label" for="radio34">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radio35" type="radio" name="radio9" value="option5">
                                                    <label class="form-check-label" for="radio35">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center;">j. Section 3 Training Procedures</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ1" type="radio" name="radioJ" value="option1" checked="true">
                                                    <label class="form-check-label" for="radioJ1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ2" type="radio" name="radioJ" value="option2">
                                                    <label class="form-check-label" for="radioJ2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ3" type="radio" name="radio8" value="option3">
                                                    <label class="form-check-label" for="radioJ3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ4" type="radio" name="radio8" value="option4">
                                                    <label class="form-check-label" for="radioJ4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ5" type="radio" name="radio8" value="option5">
                                                    <label class="form-check-label" for="radioJ5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center;">k. Section 4 Training Assessment</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioK1" type="radio" name="radioK" value="option1" checked="true">
                                                    <label class="form-check-label" for="radioK1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioK2" type="radio" name="radioK" value="option2">
                                                    <label class="form-check-label" for="radioK2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioJ3" type="radio" name="radio8" value="option3">
                                                    <label class="form-check-label" for="radioJ3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioK4" type="radio" name="radio8" value="option4">
                                                    <label class="form-check-label" for="radioK4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioK5" type="radio" name="radio8" value="option5">
                                                    <label class="form-check-label" for="radioK5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center;">l. Section 5 Training Evaluation</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioL1" type="radio" name="radioL" value="option1" checked="true">
                                                    <label class="form-check-label" for="radioL1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioL2" type="radio" name="radioL" value="option2">
                                                    <label class="form-check-label" for="radioL2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioL3" type="radio" name="radio8" value="option3">
                                                    <label class="form-check-label" for="radioL3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioL4" type="radio" name="radio8" value="option4">
                                                    <label class="form-check-label" for="radioL4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="radioL5" type="radio" name="radio8" value="option5">
                                                    <label class="form-check-label" for="radioL5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    <!--Start ps1 content-->
                    <hr class="my-5">

                    <div class="d-flex justify-content-center text-align-center mb-5">
                        <h5><b>Section 1 - Training Specification</b></h5>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>1.1 Part 1 - Management Information </b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td style="text-align: center;">a. Course Title</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1a1" type="radio" name="radioA" value="option1" checked="true">
                                                <label class="form-check-label" for="1a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1a2" type="radio" name="radioA" value="option2">
                                                <label class="form-check-label" for="1a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1a3" type="radio" name="radioA" value="option3">
                                                <label class="form-check-label" for="1a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1a4" type="radio" name="radioA" value="option4">
                                                <label class="form-check-label" for="1a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1a5" type="radio" name="radioA" value="option5">
                                                <label class="form-check-label" for="1a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">b. Level of Course</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1b1" type="radio" name="radioB" value="option1" checked="true">
                                                <label class="form-check-label" for="1b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1b2" type="radio" name="radioB" value="option2">
                                                <label class="form-check-label" for="1b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1b3" type="radio" name="radioB" value="option3">
                                                <label class="form-check-label" for="1b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1b4" type="radio" name="radioB" value="option4">
                                                <label class="form-check-label" for="1b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1b5" type="radio" name="radioB" value="option5">
                                                <label class="form-check-label" for="1b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">c. Mustering/Specialization</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1c1" type="radio" name="radioC" value="option1" checked="true">
                                                <label class="form-check-label" for="1c1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1c2" type="radio" name="radioC" value="option2">
                                                <label class="form-check-label" for="1c2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1c3" type="radio" name="radioC" value="option3">
                                                <label class="form-check-label" for="1c3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1c4" type="radio" name="radioC" value="option4">
                                                <label class="form-check-label" for="1c4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1c5" type="radio" name="radioC" value="option5">
                                                <label class="form-check-label" for="1c5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">d. Course Aim</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1d1" type="radio" name="radioD" value="option1" checked="true">
                                                <label class="form-check-label" for="1d1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1d2" type="radio" name="radioD" value="option2">
                                                <label class="form-check-label" for="1d2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1d3" type="radio" name="radioD" value="option3">
                                                <label class="form-check-label" for="1d3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1d4" type="radio" name="radioD" value="option4">
                                                <label class="form-check-label" for="1d4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1d5" type="radio" name="radioD" value="option5">
                                                <label class="form-check-label" for="1d5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">e. Course Description</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1e1" type="radio" name="radioE" value="option1" checked="true">
                                                <label class="form-check-label" for="1e1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1e2" type="radio" name="radioE" value="option2">
                                                <label class="form-check-label" for="1e2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1e3" type="radio" name="radioE" value="option3">
                                                <label class="form-check-label" for="1e3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1e4" type="radio" name="radioE" value="option4">
                                                <label class="form-check-label" for="1e4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1e5" type="radio" name="radioE" value="option5">
                                                <label class="form-check-label" for="1e5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">f. Eligibility</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1f1" type="radio" name="radioF" value="option1" checked="true">
                                                <label class="form-check-label" for="1f1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1f2" type="radio" name="radioF" value="option2">
                                                <label class="form-check-label" for="1f2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1f3" type="radio" name="radioF" value="option3">
                                                <label class="form-check-label" for="1f3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1f4" type="radio" name="radioF" value="option4">
                                                <label class="form-check-label" for="1f4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1f5" type="radio" name="radioF" value="option5">
                                                <label class="form-check-label" for="1f5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">g. Duration</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1g1" type="radio" name="radioG" value="option1" checked="true">
                                                <label class="form-check-label" for="1g1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1g2" type="radio" name="radioG" value="option2">
                                                <label class="form-check-label" for="1g2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1g3" type="radio" name="radioG" value="option3">
                                                <label class="form-check-label" for="1g3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1g4" type="radio" name="radioG" value="option4">
                                                <label class="form-check-label" for="1g4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1g5" type="radio" name="radioG" value="option5">
                                                <label class="form-check-label" for="1g5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">h. Maximum Strength</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1h1" type="radio" name="radioH" value="option1" checked="true">
                                                <label class="form-check-label" for="1h1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1h2" type="radio" name="radioH" value="option2">
                                                <label class="form-check-label" for="1h2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1h3" type="radio" name="radioH" value="option3">
                                                <label class="form-check-label" for="1h3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1h4" type="radio" name="radioH" value="option4">
                                                <label class="form-check-label" for="1h4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1h5" type="radio" name="radioH" value="option5">
                                                <label class="form-check-label" for="1h5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">i. Location of Training</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1i1" type="radio" name="radioI" value="option1" checked="true">
                                                <label class="form-check-label" for="1i1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1i2" type="radio" name="radioI" value="option2">
                                                <label class="form-check-label" for="1i2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1i3" type="radio" name="radioI" value="option3">
                                                <label class="form-check-label" for="1i3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1i4" type="radio" name="radioI" value="option4">
                                                <label class="form-check-label" for="1i4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1i5" type="radio" name="radioI" value="option5">
                                                <label class="form-check-label" for="1i5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>1.2 Part 2 - Course Training Outcomes</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <td>CTOs</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.2a1" type="radio" name="1.2a1" value="Y">
                                                    <label class="form-check-label" for="1.2a1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.2a2" type="radio" name="1.2a1" value="N">
                                                    <label class="form-check-label" for="1.2a2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.2a3" type="radio" name="1.2a1" value="N/A">
                                                    <label class="form-check-label" for="1.2a3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.2a4" type="radio" name="1.2a1" value="V">
                                                    <label class="form-check-label" for="1.2a4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.2a5" type="radio" name="1.2a1" value="C">
                                                    <label class="form-check-label" for="1.2a5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                    <td>Level</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2b1" type="radio" name="1.2b1" value="Y">
                                                <label class="form-check-label" for="1.2b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2b2" type="radio" name="1.2b1" value="N">
                                                <label class="form-check-label" for="1.2b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2b3" type="radio" name="1.2b1" value="N/A">
                                                <label class="form-check-label" for="1.2b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2b4" type="radio" name="1.2b1" value="V">
                                                <label class="form-check-label" for="1.2b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2b5" type="radio" name="1.2b1" value="C">
                                                <label class="form-check-label" for="1.2b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Attitude Statement</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2c1" type="radio" name="1.2c1" value="Y">
                                                <label class="form-check-label" for="1.2c1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2c2" type="radio" name="1.2c1" value="N">
                                                <label class="form-check-label" for="1.2c2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2c3" type="radio" name="1.2c1" value="N/A">
                                                <label class="form-check-label" for="1.2c3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2c4" type="radio" name="1.2c1" value="V">
                                                <label class="form-check-label" for="1.2c4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2c5" type="radio" name="1.2c1" value="C">
                                                <label class="form-check-label" for="1.2c5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>1.3 Cross-reference of Training Specification CTOs to Training Sessions</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Training Sessions</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3a1" type="radio" name="1.3a" value="Y">
                                                    <label class="form-check-label" for="1.3a1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3a2" type="radio" name="1.3a" value="N">
                                                    <label class="form-check-label" for="1.3a2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3a3" type="radio" name="1.3a" value="N/A">
                                                    <label class="form-check-label" for="1.3a3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3a4" type="radio" name="1.3a" value="V">
                                                    <label class="form-check-label" for="1.3a4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3a5" type="radio" name="1.3a" value="C">
                                                    <label class="form-check-label" for="1.3a5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Course Training Outcome</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3b1" type="radio" name="1.3b" value="Y">
                                                    <label class="form-check-label" for="1.3b1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3b2" type="radio" name="1.3b" value="N">
                                                    <label class="form-check-label" for="1.3b2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3b3" type="radio" name="1.3b" value="N/A">
                                                    <label class="form-check-label" for="1.3b3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3b4" type="radio" name="1.3b" value="V">
                                                    <label class="form-check-label" for="1.3b4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.3b5" type="radio" name="1.3b" value="C">
                                                    <label class="form-check-label" for="1.3b5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>1.4 Cross-reference of Training Sessions to Airworthiness Regulations</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Regulation / Standard</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4a1" type="radio" name="1.4a" value="Y">
                                                <label class="form-check-label" for="1.4a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4a2" type="radio" name="1.4a" value="N">
                                                <label class="form-check-label" for="1.4a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4a3" type="radio" name="1.4a" value="N/A">
                                                <label class="form-check-label" for="1.4a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4a4" type="radio" name="1.4a" value="V">
                                                <label class="form-check-label" for="1.4a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4a5" type="radio" name="1.4a" value="C">
                                                <label class="form-check-label" for="1.4a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Training Module</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4b1" type="radio" name="1.4b" value="Y">
                                                <label class="form-check-label" for="1.4b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4b2" type="radio" name="1.4b" value="N">
                                                <label class="form-check-label" for="1.4b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4b3" type="radio" name="1.4b" value="N/A">
                                                <label class="form-check-label" for="1.4b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4b4" type="radio" name="1.4b" value="V">
                                                <label class="form-check-label" for="1.4b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.4b5" type="radio" name="1.4b" value="C">
                                                <label class="form-check-label" for="1.4b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>1.5 Training Levels Ascribed Course Training Outcome</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Training Level</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5a1" type="radio" name="1.5a" value="Y">
                                                    <label class="form-check-label" for="1.5a1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5a2" type="radio" name="1.5a" value="N">
                                                    <label class="form-check-label" for="1.5a2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5a3" type="radio" name="1.5a" value="N/A">
                                                    <label class="form-check-label" for="1.5a3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5a4" type="radio" name="1.5a" value="V">
                                                    <label class="form-check-label" for="1.5a4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5a5" type="radio" name="1.5a" value="C">
                                                    <label class="form-check-label" for="1.5a5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Level of Performance</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5b1" type="radio" name="1.5b" value="Y">
                                                    <label class="form-check-label" for="1.5b1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5b2" type="radio" name="1.5b" value="N">
                                                    <label class="form-check-label" for="1.5b2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5b3" type="radio" name="1.5b" value="N/A">
                                                    <label class="form-check-label" for="1.5b3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5b4" type="radio" name="1.5b" value="V">
                                                    <label class="form-check-label" for="1.5b4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5b5" type="radio" name="1.5b" value="C">
                                                    <label class="form-check-label" for="1.5b5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Supervision Required</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5c1" type="radio" name="1.5c" value="Y">
                                                    <label class="form-check-label" for="1.5c1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5c2" type="radio" name="1.5c" value="N">
                                                    <label class="form-check-label" for="1.5c2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5c3" type="radio" name="1.5c" value="N/A">
                                                    <label class="form-check-label" for="1.5c3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5c4" type="radio" name="1.5c" value="V">
                                                    <label class="form-check-label" for="1.5c4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5c5" type="radio" name="1.5c" value="C">
                                                    <label class="form-check-label" for="1.5c5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>After Completing the Course, The Trainee Can</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5d1" type="radio" name="1.5d" value="Y">
                                                    <label class="form-check-label" for="1.5d1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5d2" type="radio" name="1.5d" value="N">
                                                    <label class="form-check-label" for="1.5d2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5d3" type="radio" name="1.5d" value="N/A">
                                                    <label class="form-check-label" for="1.5d3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5d4" type="radio" name="1.5d" value="V">
                                                    <label class="form-check-label" for="1.5d4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.5d5" type="radio" name="1.5d" value="C">
                                                    <label class="form-check-label" for="1.5d5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="d-flex justify-content-center text-align-center mb-5">
                        <h5><b>Section 2 - Course Management Information</b></h5>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>2.1 Course Description</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Course Aim</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6a1" type="radio" name="1.6a" value="Y">
                                                    <label class="form-check-label" for="1.6a1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6a2" type="radio" name="1.6a" value="N">
                                                    <label class="form-check-label" for="1.6a2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6a3" type="radio" name="1.6a" value="N/A">
                                                    <label class="form-check-label" for="1.6a3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6a4" type="radio" name="1.6a" value="V">
                                                    <label class="form-check-label" for="1.6a4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6a5" type="radio" name="1.6a" value="C">
                                                    <label class="form-check-label" for="1.6a5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Course Location</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6b1" type="radio" name="1.6b" value="Y">
                                                    <label class="form-check-label" for="1.6b1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6b2" type="radio" name="1.6b" value="N">
                                                    <label class="form-check-label" for="1.6b2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6b3" type="radio" name="1.6b" value="N/A">
                                                    <label class="form-check-label" for="1.6b3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6b4" type="radio" name="1.6b" value="V">
                                                    <label class="form-check-label" for="1.6b4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6b5" type="radio" name="1.6b" value="C">
                                                    <label class="form-check-label" for="1.6b5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Course Design Strategy</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6c1" type="radio" name="1.6c" value="Y">
                                                    <label class="form-check-label" for="1.6c1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6c2" type="radio" name="1.6c" value="N">
                                                    <label class="form-check-label" for="1.6c2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6c3" type="radio" name="1.6c" value="N/A">
                                                    <label class="form-check-label" for="1.6c3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6c4" type="radio" name="1.6c" value="V">
                                                    <label class="form-check-label" for="1.6c4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6c5" type="radio" name="1.6c" value="C">
                                                    <label class="form-check-label" for="1.6c5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>
                                    <tr>
                                        <td>Entrant Qualification</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center flex-row">
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6d1" type="radio" name="1.6d" value="Y">
                                                    <label class="form-check-label" for="1.6d1">Y</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6d2" type="radio" name="1.6d" value="N">
                                                    <label class="form-check-label" for="1.6d2">N</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6d3" type="radio" name="1.6d" value="N/A">
                                                    <label class="form-check-label" for="1.6d3">N/A</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6d4" type="radio" name="1.6d" value="V">
                                                    <label class="form-check-label" for="1.6d4">V</label>
                                                </div>
                                                <div class="form-check radio radio-secondary me-2">
                                                    <input class="form-check-input" id="1.6d5" type="radio" name="1.6d" value="C">
                                                    <label class="form-check-label" for="1.6d5">C</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-start text-align-start mb-5">
                            <h5><u><b>2.2 Training Module</b></u></h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div>
                            <table class="table table-bordered col-12">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Description
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Comply
                                            </div>
                                        </th>
                                        <th>
                                            <div class="d-flex justify-content-center align-items-center">
                                                Remarks
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Training Module</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.7a1" type="radio" name="1.7a" value="Y">
                                                <label class="form-check-label" for="1.7a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.7a2" type="radio" name="1.7a" value="N">
                                                <label class="form-check-label" for="1.7a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.7a3" type="radio" name="1.7a" value="N/A">
                                                <label class="form-check-label" for="1.7a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.7a4" type="radio" name="1.7a" value="V">
                                                <label class="form-check-label" for="1.7a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.7a5" type="radio" name="1.7a" value="C">
                                                <label class="form-check-label" for="1.7a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!--end ps1 content-->

                    <hr class="my-5">

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <label for="type_of_audit">IC No</label>
                        </div>
                        <div class="col-8">
                            <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <label for="desktop_audit_completed">Appointed Officer (PS1)</label>
                        </div>
                        <div class="col-8">
                            <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                                <option>-</option>
                                <option>PS1 ATTR - Lt Kol Lua Pei Ting TUDM (373295)</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-secondary"  onclick="alert('Form submission is not allowed in demo version')">Update</button>
                        <button type="submit" class="btn btn-primary" id="submitChecklist">Submit</button>
                    </div>
                </div>
                </div>

                <div class="card"  id="mtoeview" style="display: none;">
                        <div>
                            <div class="card-header bg-primary text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>PS2-Curriculum On Desk Review Checklist</div>
                                    <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/curriculum.pdf') ?>', '_blank')">
                                        <span class="me-2">Print</span> <i class="fa fa-print"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body py-4 px-5">
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Type of Audit</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Initial</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Organization Name</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">: </span>Naval Air Headquarters (HQ NAVAIR)</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70"></p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>lype/ lask I rarnrng</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Scope Of Training</p>
                                </div>
                                <div class="col-8">
                                    <p><span>:</span> Aeromechanical and Avionics Technician (refer 147.A.05. Aeromechanical and Avionics in Aeronautical Engineering) (Why only Technician? How about Air Engineer Officer?)</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Level Of Training</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Aircraft Type Training - Course Level 2</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Equivalents Training Standard</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>N/A</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Course Title</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Service and Ground Handling Training</p>
                                </div>
                            </div>


                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Curriculum Control Number</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>HQ NAVAIR/DGTA/CL2</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Curriculum Revision Number</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Rev.a</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Main Customer</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Technical personal who has completed and passed Course Level 1 General Familiarisation Training.</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">SAO Sponsor Letter</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span></p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Government of Malaysia Contract Number</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>N/A</p>
                                </div>
                            </div>

                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Date Received</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>2 Sep 24 (Refer MK UDARA.600-1/4/5 JLD.3-(45)) bertarikh 30 Ogos 24</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Course Objective</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>The aims of Service and Ground Handling Training are to provide technical personal with knowledge and skill of Service and Ground Handling :Jeas task prior to award competency certification, or to proceed with the Line & Base Maintenance Training.</p>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-center text-align-center mb-4">
                                <h5>TABLE OF CONTENT</h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span>:</span></p>
                                </div>
                            </div>

                            <div>
                                <table class="table table-bordered col-12">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="d-flex justify-content-center align-items-center">
                                                    Description
                                                </div>
                                            </th>
                                            <th>
                                                <div class="d-flex justify-content-center align-items-center">
                                                    Comply
                                                </div>
                                            </th>
                                            <th>
                                                <div class="d-flex justify-content-center align-items-center">
                                                    Remarks
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td style="text-align: center;">b. List of Effective Pages</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Amendment Index</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">c. Record of Revision</td>  
                                        <td style="text-align: center;" class="text-success">Y (Provide Information)</td>  
                                        <td style="text-align: center;">N/A</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">d. Distribution List</td>  
                                        <td style="text-align: center;" class="text-success">Y (Provide Information)</td>  
                                        <td style="text-align: center;">N/A</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">e. Table of Contents</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">No evidence of table of content and pages containing all sections (refer Curricula Guidelines MSTAR 147)</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">f. List of Abbreviations</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Need evidence</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">g. Section 1 Training Specification</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">h. Section 2 Course Management Information</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">i. Section 3 Course Resources Requirements</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">j. Section 4 Modules of Training</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">k. Section 5 Assessment Plans</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">l. Section 6 Instructor Guides</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    <tr>
                                        <td style="text-align: center;">m. Others</td>  
                                        <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                                        <td style="text-align: center;">Refer checklist e</td>  
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!--Start ps1 content-->
                            <hr class="my-5">

                            <div class="d-flex justify-content-center text-align-center mb-5">
                                <h5><b>Section 1 - Training Specification</b></h5>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>1.1 Part 1 - Management Information </b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. Course Title</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>        
                                                <td style="text-align:center;"></td>                  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">a. Course Title</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Level of Course</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;">Course Level 2</td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">c. Mustering/Specialization</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">d. Course Aim</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">e. Course Description</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;">4 modules</td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">f. Eligibility</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">g. Duration</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>  
                                                <td style="text-align:center;">2 weeks and 2 days (84.0 hours @ 3 weeks, this course not tally with statement page S2-6 para 2.5.1)</td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">h. Maximum Strength</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;">28 (min: 1)</td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">i. Location of Training</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>1.2 Part 2 - Course Training Outcomes</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. CTOs</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>        
                                                <td style="text-align:center;">Refer MSTAR 66 (CTO for CL 2 should be 6 excluding the attitude statement).</td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Level</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">c. Attitude Statement</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>  
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>1.3 Cross-reference of Training Specification CTOs to Training Sessions</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. Training Sessions</td>  
                                                <td style="text-align:center;" class="text-danger">C</td>        
                                                <td style="text-align:center;">
                                                </td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Course Training Outcomee</td>  
                                                <td style="text-align:center;" class="text-primary">N</td>        
                                                <td style="text-align:center;">Refer checklist 1.2a.</td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>1.4 Cross-reference of Training Sessions to Airworthiness Regulations</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. Regulation / Standard</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>        
                                                <td style="text-align:center;">
                                                    Page S1 - 6: <br>
                                                    a. Para 2. 145.A.35 Certifying Staff, S1,1pePa'i58F Staff & Support Staff.<br>
                                                    b. Para 3. 145.A.40 Equipment, Tools & Materiel.<br>
                                                    c. Para 4. 145.A.42 Acceptance of Components.<br>
                                                    d. Para 7. 145.A.55 Maintenance and Airworthiness Review Records.<br>
                                                    e. Para 9. 145.A.300 147.A.300.<br>
                                                    f. Para 10. 145.A.305 147.A.305.<br>
                                                    g. Module 4 should remark on all MSTAR regulations.
                                                </td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Training Module</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>1.5 Training Levels Ascribed Course Training Outcome</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. Training Level</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Level of Performance</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">c. Supervision Required</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">d. After Completing the Course, The Trainee Can</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <hr class="my-5">

                            <div class="d-flex justify-content-center text-align-center mb-5">
                                <h5><b>Section 2 - Course Management Information</b></h5>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>2.1 Course Description</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">a. Course Aim</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">b. Course Location</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">c. Course Design Strategy</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                            <tr>
                                                <td style="text-align:center;">d. Entrant Qualification</td>  
                                                <td style="text-align:center;" class="text-primary">C</td>        
                                                <td style="text-align:center;"></td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="mb-5">
                                <div class="d-flex justify-content-start text-align-start mb-5">
                                    <h5><u><b>2.2 Training Module</b></u></h5>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <p class="w-70">Regulation</p>
                                    </div>
                                    <div class="col-8">
                                        <p class="w-30"><span class="me-1">:</span></p>
                                    </div>
                                </div>

                                <div>
                                    <table class="table table-bordered col-12">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Description
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Comply
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        Remarks
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;">Training Module</td>  
                                                <td style="text-align:center;" class="text-danger">N</td>        
                                                <td style="text-align:center;">
                                                    a. Total hours Module 4 should theory not include the revision and assessment.<br>
                                                    b. Revision and assessment shall allocate in the Theoretical or Practical Assessment activity.<br>
                                                    c. Replace SKA to KA.<br>
                                                    d. Replace SPA to PA.
                                                </td>  
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <hr class="my-5">

                            <!--end ps1 content-->
                            <div class="d-flex justify-content-center my-5">
                                <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside Curriculum checklist ---</h5>
                            </div>

                            <div class="col-12">
                                <table class="table table-bordered text-center">
                                    <thead class="bg-light">
                                    <tr>
                                        <th scope="col"><b>Name & Signature</b></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>
                                        <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                        <p>Mej Mohd Azlan bin Hashimi</p>
                                        <p>PS 2 CES</p>
                                        <p>12 February 2025</p>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                    </div>
                </div>
            </div>
        </div>

        <!--ps1 review-->
        <div class="row">
            <div class="col-12">

                <div class="card" id="ps1review" style="display:none;">
                    <div class="card-header bg-info">
                        PS1 - Review Confirmation
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs1" id="radio1.1" value="reviewed">
                                        <label class="form-check-label" for="radio1.1">Reviewed</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs1" id="radio1.2" value="rework">
                                        <label class="form-check-label" for="radio1.2">Rework</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="type_of_audit">IC No</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary" id="submitPs1">Submit</button>
                            </div>
                    </div>
                </div>

                <div class="card" id="ps1view" style="display:none;">
                    <div class="card-header bg-info">
                        PS1 - Review Confirmation
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Comments</p></div>
                            <div class="col-8">
                                <p>
                                : Refer checklist, nil information on alternative, theoretical & practical location
                                </p>
                            </div>
                        </div>

                        <div class="d-flex my-5">
                            <div class="col-4"><p>Status</p></div>
                            <div class="col-8">
                                <span class="badge badge-success">Reviewed</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-bordered text-center">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Kol Lua Pei Ting</p>
                                    <p>PS 1 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card" id="ps1viewrework" style="display:none;">
                    <div class="card-header bg-info">
                        PS1 - Review Confirmation
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Comments</p></div>
                            <div class="col-8">
                                <p>
                                : Refer checklist, nil information on alternative, theoretical & practical location
                                </p>
                            </div>
                        </div>

                        <div class="d-flex my-5">
                            <div class="col-4"><p>Status</p></div>
                            <div class="col-8">
                                <span class="badge badge-danger">Rework</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-bordered text-center">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Kol Lua Pei Ting</p>
                                    <p>PS 1 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!--ps2 mtoe rework-->
        <div class="row">
            <div class="col-12">
                <div class="card" id="mtoerework" style="display: none;">
            <div>
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PS2-Curriculum Desktop Audit Checklist</div>
                    </div>
                </div>
            </div>
            <div class="card-body py-4 px-5">
                    <div>
                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="type_of_audit">Type of Audit</label>
                            </div>
                            <div class="col-8">
                                <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                                    <option>-</option>
                                    <option>Initial</option>
                                    <option>Revised</option>
                                    <option>New Scope</option>
                                    <option>Others</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="organisation_name">Organisation Name</label>
                            </div>
                            <div class="col-8">
                                <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                                    <option>-</option>
                                    <option>Aerospace 1 Sdn Bhd</option>
                                    <option>Aerospace 2 Sdn Bhd</option>
                                    <option>Tentera Udara Diraja Malaysia</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="level_applied">Level Of Training</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="level_applied" name="level_applied" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="scope_applied">Scope Applied</label>
                            </div>
                            <div class="col-8">
                                <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="equivalents_standard">Equivalents Training Standard</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="equivalents_standard">Course Title</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="equivalents_standard">Curriculum Control Number</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="equivalents_standard">Curriculum Revision Number</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="equivalents_standard">Main Customer</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="sponsor_letter">SAO Sponsor Letter</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="sponsor_letter" name="sponsor_letter" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="gov_contract_number">Government of Malaysia Contract Number</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="gov_contract_number" name="gov_contract_number" class="form-control">
                            </div>
                        </div>
                        

                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="gov_contract_number">Date Received</label>
                            </div>
                            <div class="col-8">
                                <input type="text" id="gov_contract_number" name="gov_contract_number" class="form-control">
                            </div>
                        </div>


                        <div class="d-flex mb-4">
                            <div class="col-4">
                                <label for="scope_applied">Course Objective</label>
                            </div>
                            <div class="col-8">
                                <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-center text-align-center mb-4">
                        <h5>TABLE OF CONTENT</h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: center;">a. Preface</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                <label class="form-check-label" for="radio1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                <label class="form-check-label" for="radio2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                <label class="form-check-label" for="radio3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                <label class="form-check-label" for="radio4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio5" type="radio" name="radio1" value="option5">
                                                <label class="form-check-label" for="radio5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">b. List of Effective Pages</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio6" type="radio" name="radio2" value="option1" checked="true">
                                                <label class="form-check-label" for="radio6">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio7" type="radio" name="radio2" value="option2">
                                                <label class="form-check-label" for="radio7">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio8" type="radio" name="radio2" value="option3">
                                                <label class="form-check-label" for="radio8">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio9" type="radio" name="radio2" value="option4">
                                                <label class="form-check-label" for="radio9">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio10" type="radio" name="radio2" value="option5">
                                                <label class="form-check-label" for="radio10">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">c. Record of Revision</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio11" type="radio" name="radio3" value="option1" checked="true">
                                                <label class="form-check-label" for="radio11">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio12" type="radio" name="radio3" value="option2">
                                                <label class="form-check-label" for="radio12">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio13" type="radio" name="radio3" value="option3">
                                                <label class="form-check-label" for="radio13">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio14" type="radio" name="radio3" value="option4">
                                                <label class="form-check-label" for="radio14">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio15" type="radio" name="radio3" value="option5">
                                                <label class="form-check-label" for="radio15">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">D. Distribution List</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio11" type="radio" name="radioD1" value="option1" checked="true">
                                                <label class="form-check-label" for="radio11">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio12" type="radio" name="radioD2" value="option2">
                                                <label class="form-check-label" for="radio12">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio13" type="radio" name="radioD3" value="option3">
                                                <label class="form-check-label" for="radio13">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio14" type="radio" name="radioD4" value="option4">
                                                <label class="form-check-label" for="radio14">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio15" type="radio" name="radioD5" value="option5">
                                                <label class="form-check-label" for="radio15">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">e. Table of Contents</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio16" type="radio" name="radio4" value="option1" checked>
                                                <label class="form-check-label" for="radio16">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio17" type="radio" name="radio4" value="option2">
                                                <label class="form-check-label" for="radio17">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio18" type="radio" name="radio4" value="option3">
                                                <label class="form-check-label" for="radio18">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio19" type="radio" name="radio4" value="option4">
                                                <label class="form-check-label" for="radio19">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio20" type="radio" name="radio4" value="option5">
                                                <label class="form-check-label" for="radio20">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">f. List of Abbreviations</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio21" type="radio" name="radio5" value="option1" checked>
                                                <label class="form-check-label" for="radio21">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio22" type="radio" name="radio5" value="option2">
                                                <label class="form-check-label" for="radio22">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio23" type="radio" name="radio5" value="option3">
                                                <label class="form-check-label" for="radio23">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio24" type="radio" name="radio5" value="option4">
                                                <label class="form-check-label" for="radio24">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio25" type="radio" name="radio5" value="option5">
                                                <label class="form-check-label" for="radio25">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">g. Training Modules</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio21" type="radio" name="radio7" value="option1" checked="true">
                                                <label class="form-check-label" for="radio21">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio22" type="radio" name="radio7" value="option2">
                                                <label class="form-check-label" for="radio22">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio23" type="radio" name="radio7" value="option3">
                                                <label class="form-check-label" for="radio23">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio24" type="radio" name="radio7" value="option4">
                                                <label class="form-check-label" for="radio24">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio25" type="radio" name="radio7" value="option5">
                                                <label class="form-check-label" for="radio25">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">h. Training Specification</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio26" type="radio" name="radio8" value="option1" checked="true">
                                                <label class="form-check-label" for="radio26">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio27" type="radio" name="radio8" value="option2">
                                                <label class="form-check-label" for="radio27">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio28" type="radio" name="radio8" value="option3">
                                                <label class="form-check-label" for="radio28">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio29" type="radio" name="radio8" value="option4">
                                                <label class="form-check-label" for="radio29">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio30" type="radio" name="radio8" value="option5">
                                                <label class="form-check-label" for="radio30">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">i. Training Objectives</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio31" type="radio" name="radio9" value="option1" checked="true">
                                                <label class="form-check-label" for="radio31">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio32" type="radio" name="radio9" value="option2">
                                                <label class="form-check-label" for="radio32">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio33" type="radio" name="radio9" value="option3">
                                                <label class="form-check-label" for="radio33">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio34" type="radio" name="radio9" value="option4">
                                                <label class="form-check-label" for="radio34">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radio35" type="radio" name="radio9" value="option5">
                                                <label class="form-check-label" for="radio35">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">j. Section 3 Training Procedures</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ1" type="radio" name="radioJ" value="option1" checked="true">
                                                <label class="form-check-label" for="radioJ1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ2" type="radio" name="radioJ" value="option2">
                                                <label class="form-check-label" for="radioJ2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ3" type="radio" name="radio8" value="option3">
                                                <label class="form-check-label" for="radioJ3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ4" type="radio" name="radio8" value="option4">
                                                <label class="form-check-label" for="radioJ4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ5" type="radio" name="radio8" value="option5">
                                                <label class="form-check-label" for="radioJ5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">k. Section 4 Training Assessment</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioK1" type="radio" name="radioK" value="option1" checked="true">
                                                <label class="form-check-label" for="radioK1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioK2" type="radio" name="radioK" value="option2">
                                                <label class="form-check-label" for="radioK2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioJ3" type="radio" name="radio8" value="option3">
                                                <label class="form-check-label" for="radioJ3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioK4" type="radio" name="radio8" value="option4">
                                                <label class="form-check-label" for="radioK4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioK5" type="radio" name="radio8" value="option5">
                                                <label class="form-check-label" for="radioK5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                                <tr>
                                    <td style="text-align: center;">l. Section 5 Training Evaluation</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioL1" type="radio" name="radioL" value="option1" checked="true">
                                                <label class="form-check-label" for="radioL1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioL2" type="radio" name="radioL" value="option2">
                                                <label class="form-check-label" for="radioL2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioL3" type="radio" name="radio8" value="option3">
                                                <label class="form-check-label" for="radioL3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioL4" type="radio" name="radio8" value="option4">
                                                <label class="form-check-label" for="radioL4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="radioL5" type="radio" name="radio8" value="option5">
                                                <label class="form-check-label" for="radioL5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                <!--Start ps1 content-->
                <hr class="my-5">

                <div class="d-flex justify-content-center text-align-center mb-5">
                    <h5><b>Section 1 - Training Specification</b></h5>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.1 Part 1 - Management Information </b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td style="text-align: center;">a. Course Title</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1a1" type="radio" name="radioA" value="option1" checked="true">
                                            <label class="form-check-label" for="1a1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1a2" type="radio" name="radioA" value="option2">
                                            <label class="form-check-label" for="1a2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1a3" type="radio" name="radioA" value="option3">
                                            <label class="form-check-label" for="1a3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1a4" type="radio" name="radioA" value="option4">
                                            <label class="form-check-label" for="1a4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1a5" type="radio" name="radioA" value="option5">
                                            <label class="form-check-label" for="1a5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">b. Level of Course</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1b1" type="radio" name="radioB" value="option1" checked="true">
                                            <label class="form-check-label" for="1b1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1b2" type="radio" name="radioB" value="option2">
                                            <label class="form-check-label" for="1b2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1b3" type="radio" name="radioB" value="option3">
                                            <label class="form-check-label" for="1b3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1b4" type="radio" name="radioB" value="option4">
                                            <label class="form-check-label" for="1b4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1b5" type="radio" name="radioB" value="option5">
                                            <label class="form-check-label" for="1b5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">c. Mustering/Specialization</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1c1" type="radio" name="radioC" value="option1" checked="true">
                                            <label class="form-check-label" for="1c1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1c2" type="radio" name="radioC" value="option2">
                                            <label class="form-check-label" for="1c2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1c3" type="radio" name="radioC" value="option3">
                                            <label class="form-check-label" for="1c3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1c4" type="radio" name="radioC" value="option4">
                                            <label class="form-check-label" for="1c4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1c5" type="radio" name="radioC" value="option5">
                                            <label class="form-check-label" for="1c5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">d. Course Aim</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1d1" type="radio" name="radioD" value="option1" checked="true">
                                            <label class="form-check-label" for="1d1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1d2" type="radio" name="radioD" value="option2">
                                            <label class="form-check-label" for="1d2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1d3" type="radio" name="radioD" value="option3">
                                            <label class="form-check-label" for="1d3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1d4" type="radio" name="radioD" value="option4">
                                            <label class="form-check-label" for="1d4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1d5" type="radio" name="radioD" value="option5">
                                            <label class="form-check-label" for="1d5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">e. Course Description</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1e1" type="radio" name="radioE" value="option1" checked="true">
                                            <label class="form-check-label" for="1e1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1e2" type="radio" name="radioE" value="option2">
                                            <label class="form-check-label" for="1e2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1e3" type="radio" name="radioE" value="option3">
                                            <label class="form-check-label" for="1e3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1e4" type="radio" name="radioE" value="option4">
                                            <label class="form-check-label" for="1e4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1e5" type="radio" name="radioE" value="option5">
                                            <label class="form-check-label" for="1e5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">f. Eligibility</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1f1" type="radio" name="radioF" value="option1" checked="true">
                                            <label class="form-check-label" for="1f1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1f2" type="radio" name="radioF" value="option2">
                                            <label class="form-check-label" for="1f2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1f3" type="radio" name="radioF" value="option3">
                                            <label class="form-check-label" for="1f3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1f4" type="radio" name="radioF" value="option4">
                                            <label class="form-check-label" for="1f4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1f5" type="radio" name="radioF" value="option5">
                                            <label class="form-check-label" for="1f5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">g. Duration</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1g1" type="radio" name="radioG" value="option1" checked="true">
                                            <label class="form-check-label" for="1g1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1g2" type="radio" name="radioG" value="option2">
                                            <label class="form-check-label" for="1g2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1g3" type="radio" name="radioG" value="option3">
                                            <label class="form-check-label" for="1g3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1g4" type="radio" name="radioG" value="option4">
                                            <label class="form-check-label" for="1g4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1g5" type="radio" name="radioG" value="option5">
                                            <label class="form-check-label" for="1g5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">h. Maximum Strength</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1h1" type="radio" name="radioH" value="option1" checked="true">
                                            <label class="form-check-label" for="1h1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1h2" type="radio" name="radioH" value="option2">
                                            <label class="form-check-label" for="1h2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1h3" type="radio" name="radioH" value="option3">
                                            <label class="form-check-label" for="1h3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1h4" type="radio" name="radioH" value="option4">
                                            <label class="form-check-label" for="1h4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1h5" type="radio" name="radioH" value="option5">
                                            <label class="form-check-label" for="1h5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            <tr>
                                <td style="text-align: center;">i. Location of Training</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1i1" type="radio" name="radioI" value="option1" checked="true">
                                            <label class="form-check-label" for="1i1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1i2" type="radio" name="radioI" value="option2">
                                            <label class="form-check-label" for="1i2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1i3" type="radio" name="radioI" value="option3">
                                            <label class="form-check-label" for="1i3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1i4" type="radio" name="radioI" value="option4">
                                            <label class="form-check-label" for="1i4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1i5" type="radio" name="radioI" value="option5">
                                            <label class="form-check-label" for="1i5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>


                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.2 Part 2 - Course Training Outcomes</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>CTOs</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2a1" type="radio" name="1.2a1" value="Y">
                                                <label class="form-check-label" for="1.2a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2a2" type="radio" name="1.2a1" value="N">
                                                <label class="form-check-label" for="1.2a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2a3" type="radio" name="1.2a1" value="N/A">
                                                <label class="form-check-label" for="1.2a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2a4" type="radio" name="1.2a1" value="V">
                                                <label class="form-check-label" for="1.2a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.2a5" type="radio" name="1.2a1" value="C">
                                                <label class="form-check-label" for="1.2a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                <td>Level</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2b1" type="radio" name="1.2b1" value="Y">
                                            <label class="form-check-label" for="1.2b1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2b2" type="radio" name="1.2b1" value="N">
                                            <label class="form-check-label" for="1.2b2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2b3" type="radio" name="1.2b1" value="N/A">
                                            <label class="form-check-label" for="1.2b3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2b4" type="radio" name="1.2b1" value="V">
                                            <label class="form-check-label" for="1.2b4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2b5" type="radio" name="1.2b1" value="C">
                                            <label class="form-check-label" for="1.2b5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>
                            <tr>
                                <td>Attitude Statement</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2c1" type="radio" name="1.2c1" value="Y">
                                            <label class="form-check-label" for="1.2c1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2c2" type="radio" name="1.2c1" value="N">
                                            <label class="form-check-label" for="1.2c2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2c3" type="radio" name="1.2c1" value="N/A">
                                            <label class="form-check-label" for="1.2c3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2c4" type="radio" name="1.2c1" value="V">
                                            <label class="form-check-label" for="1.2c4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.2c5" type="radio" name="1.2c1" value="C">
                                            <label class="form-check-label" for="1.2c5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.3 Cross-reference of Training Specification CTOs to Training Sessions</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Training Sessions</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3a1" type="radio" name="1.3a" value="Y">
                                                <label class="form-check-label" for="1.3a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3a2" type="radio" name="1.3a" value="N">
                                                <label class="form-check-label" for="1.3a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3a3" type="radio" name="1.3a" value="N/A">
                                                <label class="form-check-label" for="1.3a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3a4" type="radio" name="1.3a" value="V">
                                                <label class="form-check-label" for="1.3a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3a5" type="radio" name="1.3a" value="C">
                                                <label class="form-check-label" for="1.3a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Course Training Outcome</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3b1" type="radio" name="1.3b" value="Y">
                                                <label class="form-check-label" for="1.3b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3b2" type="radio" name="1.3b" value="N">
                                                <label class="form-check-label" for="1.3b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3b3" type="radio" name="1.3b" value="N/A">
                                                <label class="form-check-label" for="1.3b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3b4" type="radio" name="1.3b" value="V">
                                                <label class="form-check-label" for="1.3b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.3b5" type="radio" name="1.3b" value="C">
                                                <label class="form-check-label" for="1.3b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.4 Cross-reference of Training Sessions to Airworthiness Regulations</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Regulation / Standard</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4a1" type="radio" name="1.4a" value="Y">
                                            <label class="form-check-label" for="1.4a1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4a2" type="radio" name="1.4a" value="N">
                                            <label class="form-check-label" for="1.4a2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4a3" type="radio" name="1.4a" value="N/A">
                                            <label class="form-check-label" for="1.4a3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4a4" type="radio" name="1.4a" value="V">
                                            <label class="form-check-label" for="1.4a4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4a5" type="radio" name="1.4a" value="C">
                                            <label class="form-check-label" for="1.4a5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>
                            <tr>
                                <td>Training Module</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4b1" type="radio" name="1.4b" value="Y">
                                            <label class="form-check-label" for="1.4b1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4b2" type="radio" name="1.4b" value="N">
                                            <label class="form-check-label" for="1.4b2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4b3" type="radio" name="1.4b" value="N/A">
                                            <label class="form-check-label" for="1.4b3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4b4" type="radio" name="1.4b" value="V">
                                            <label class="form-check-label" for="1.4b4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.4b5" type="radio" name="1.4b" value="C">
                                            <label class="form-check-label" for="1.4b5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.5 Training Levels Ascribed Course Training Outcome</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Training Level</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5a1" type="radio" name="1.5a" value="Y">
                                                <label class="form-check-label" for="1.5a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5a2" type="radio" name="1.5a" value="N">
                                                <label class="form-check-label" for="1.5a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5a3" type="radio" name="1.5a" value="N/A">
                                                <label class="form-check-label" for="1.5a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5a4" type="radio" name="1.5a" value="V">
                                                <label class="form-check-label" for="1.5a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5a5" type="radio" name="1.5a" value="C">
                                                <label class="form-check-label" for="1.5a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Level of Performance</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5b1" type="radio" name="1.5b" value="Y">
                                                <label class="form-check-label" for="1.5b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5b2" type="radio" name="1.5b" value="N">
                                                <label class="form-check-label" for="1.5b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5b3" type="radio" name="1.5b" value="N/A">
                                                <label class="form-check-label" for="1.5b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5b4" type="radio" name="1.5b" value="V">
                                                <label class="form-check-label" for="1.5b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5b5" type="radio" name="1.5b" value="C">
                                                <label class="form-check-label" for="1.5b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Supervision Required</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5c1" type="radio" name="1.5c" value="Y">
                                                <label class="form-check-label" for="1.5c1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5c2" type="radio" name="1.5c" value="N">
                                                <label class="form-check-label" for="1.5c2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5c3" type="radio" name="1.5c" value="N/A">
                                                <label class="form-check-label" for="1.5c3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5c4" type="radio" name="1.5c" value="V">
                                                <label class="form-check-label" for="1.5c4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5c5" type="radio" name="1.5c" value="C">
                                                <label class="form-check-label" for="1.5c5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>After Completing the Course, The Trainee Can</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5d1" type="radio" name="1.5d" value="Y">
                                                <label class="form-check-label" for="1.5d1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5d2" type="radio" name="1.5d" value="N">
                                                <label class="form-check-label" for="1.5d2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5d3" type="radio" name="1.5d" value="N/A">
                                                <label class="form-check-label" for="1.5d3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5d4" type="radio" name="1.5d" value="V">
                                                <label class="form-check-label" for="1.5d4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.5d5" type="radio" name="1.5d" value="C">
                                                <label class="form-check-label" for="1.5d5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-5">

                <div class="d-flex justify-content-center text-align-center mb-5">
                    <h5><b>Section 2 - Course Management Information</b></h5>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>2.1 Course Description</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Course Aim</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6a1" type="radio" name="1.6a" value="Y">
                                                <label class="form-check-label" for="1.6a1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6a2" type="radio" name="1.6a" value="N">
                                                <label class="form-check-label" for="1.6a2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6a3" type="radio" name="1.6a" value="N/A">
                                                <label class="form-check-label" for="1.6a3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6a4" type="radio" name="1.6a" value="V">
                                                <label class="form-check-label" for="1.6a4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6a5" type="radio" name="1.6a" value="C">
                                                <label class="form-check-label" for="1.6a5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Course Location</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6b1" type="radio" name="1.6b" value="Y">
                                                <label class="form-check-label" for="1.6b1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6b2" type="radio" name="1.6b" value="N">
                                                <label class="form-check-label" for="1.6b2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6b3" type="radio" name="1.6b" value="N/A">
                                                <label class="form-check-label" for="1.6b3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6b4" type="radio" name="1.6b" value="V">
                                                <label class="form-check-label" for="1.6b4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6b5" type="radio" name="1.6b" value="C">
                                                <label class="form-check-label" for="1.6b5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Course Design Strategy</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6c1" type="radio" name="1.6c" value="Y">
                                                <label class="form-check-label" for="1.6c1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6c2" type="radio" name="1.6c" value="N">
                                                <label class="form-check-label" for="1.6c2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6c3" type="radio" name="1.6c" value="N/A">
                                                <label class="form-check-label" for="1.6c3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6c4" type="radio" name="1.6c" value="V">
                                                <label class="form-check-label" for="1.6c4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6c5" type="radio" name="1.6c" value="C">
                                                <label class="form-check-label" for="1.6c5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>
                                <tr>
                                    <td>Entrant Qualification</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center flex-row">
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6d1" type="radio" name="1.6d" value="Y">
                                                <label class="form-check-label" for="1.6d1">Y</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6d2" type="radio" name="1.6d" value="N">
                                                <label class="form-check-label" for="1.6d2">N</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6d3" type="radio" name="1.6d" value="N/A">
                                                <label class="form-check-label" for="1.6d3">N/A</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6d4" type="radio" name="1.6d" value="V">
                                                <label class="form-check-label" for="1.6d4">V</label>
                                            </div>
                                            <div class="form-check radio radio-secondary me-2">
                                                <input class="form-check-input" id="1.6d5" type="radio" name="1.6d" value="C">
                                                <label class="form-check-label" for="1.6d5">C</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>2.2 Training Module</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Training Module</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center flex-row">
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.7a1" type="radio" name="1.7a" value="Y">
                                            <label class="form-check-label" for="1.7a1">Y</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.7a2" type="radio" name="1.7a" value="N">
                                            <label class="form-check-label" for="1.7a2">N</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.7a3" type="radio" name="1.7a" value="N/A">
                                            <label class="form-check-label" for="1.7a3">N/A</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.7a4" type="radio" name="1.7a" value="V">
                                            <label class="form-check-label" for="1.7a4">V</label>
                                        </div>
                                        <div class="form-check radio radio-secondary me-2">
                                            <input class="form-check-input" id="1.7a5" type="radio" name="1.7a" value="C">
                                            <label class="form-check-label" for="1.7a5">C</label>
                                        </div>
                                    </div>
                                </td>
                                <td><input type="text" class="form-control text-center" name="remarks[]"></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end ps1 content-->

                <hr class="my-5">

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <label for="type_of_audit">IC No</label>
                    </div>
                    <div class="col-8">
                        <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <label for="desktop_audit_completed">Appointed Officer (PS1)</label>
                    </div>
                    <div class="col-8">
                        <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                            <option>-</option>
                            <option>PS1 ATTR - Lt Kol Lua Pei Ting TUDM (373295)</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-secondary"  onclick="alert('Form submission is not allowed in demo version')">Update</button>
                    <button type="submit" class="btn btn-primary" id="submitRework">Submit</button>
                </div>
                </form>
            </div>
                </div>

                <div class="card" id="mtoereworkview" style="display: none;">
            <div>
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PS2-Curriculum On Desk Review Checklist</div>
                        <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/curriculum.pdf') ?>', '_blank')">
                            <span class="me-2">Print</span> <i class="fa fa-print"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body py-4 px-5">
                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Type of Audit</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>Initial</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Organization Name</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">: </span>Naval Air Headquarters (HQ NAVAIR)</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70"></p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>lype/ lask I rarnrng</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Scope Of Training</p>
                    </div>
                    <div class="col-8">
                        <p><span>:</span> Aeromechanical and Avionics Technician (refer 147.A.05. Aeromechanical and Avionics in Aeronautical Engineering) (Why only Technician? How about Air Engineer Officer?)</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Level Of Training</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>Aircraft Type Training - Course Level 2</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Equivalents Training Standard</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>N/A</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Course Title</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>Service and Ground Handling Training</p>
                    </div>
                </div>


                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Curriculum Control Number</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>HQ NAVAIR/DGTA/CL2</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Curriculum Revision Number</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>Rev.a</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Main Customer</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>Technical personal who has completed and passed Course Level 1 General Familiarisation Training.</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">SAO Sponsor Letter</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span></p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Government of Malaysia Contract Number</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>N/A</p>
                    </div>
                </div>

                
                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Date Received</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>2 Sep 24 (Refer MK UDARA.600-1/4/5 JLD.3-(45)) bertarikh 30 Ogos 24</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Course Objective</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span class="me-1">:</span>The aims of Service and Ground Handling Training are to provide technical personal with knowledge and skill of Service and Ground Handling :Jeas task prior to award competency certification, or to proceed with the Line & Base Maintenance Training.</p>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-center text-align-center mb-4">
                    <h5>TABLE OF CONTENT</h5>
                </div>

                <div class="d-flex mb-4">
                    <div class="col-4">
                        <p class="w-70">Regulation</p>
                    </div>
                    <div class="col-8">
                        <p class="w-30"><span>:</span></p>
                    </div>
                </div>

                <div>
                    <table class="table table-bordered col-12">
                        <thead>
                            <tr>
                                <th>
                                    <div class="d-flex justify-content-center align-items-center">
                                        Description
                                    </div>
                                </th>
                                <th>
                                    <div class="d-flex justify-content-center align-items-center">
                                        Comply
                                    </div>
                                </th>
                                <th>
                                    <div class="d-flex justify-content-center align-items-center">
                                        Remarks
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td style="text-align: center;">b. List of Effective Pages</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Amendment Index</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">c. Record of Revision</td>  
                            <td style="text-align: center;" class="text-success">Y (Provide Information)</td>  
                            <td style="text-align: center;">N/A</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">d. Distribution List</td>  
                            <td style="text-align: center;" class="text-success">Y (Provide Information)</td>  
                            <td style="text-align: center;">N/A</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">e. Table of Contents</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">No evidence of table of content and pages containing all sections (refer Curricula Guidelines MSTAR 147)</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">f. List of Abbreviations</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Need evidence</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">g. Section 1 Training Specification</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">h. Section 2 Course Management Information</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">i. Section 3 Course Resources Requirements</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">j. Section 4 Modules of Training</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">k. Section 5 Assessment Plans</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">l. Section 6 Instructor Guides</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        <tr>
                            <td style="text-align: center;">m. Others</td>  
                            <td style="text-align: center;" class="text-danger">N (Not Complied)</td>  
                            <td style="text-align: center;">Refer checklist e</td>  
                        </tr>
                        </tbody>
                    </table>
                </div>

                <!--Start ps1 content-->
                <hr class="my-5">

                <div class="d-flex justify-content-center text-align-center mb-5">
                    <h5><b>Section 1 - Training Specification</b></h5>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.1 Part 1 - Management Information </b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. Course Title</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>        
                                    <td style="text-align:center;"></td>                  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">a. Course Title</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Level of Course</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;">Course Level 2</td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">c. Mustering/Specialization</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">d. Course Aim</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">e. Course Description</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;">4 modules</td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">f. Eligibility</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">g. Duration</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>  
                                    <td style="text-align:center;">2 weeks and 2 days (84.0 hours @ 3 weeks, this course not tally with statement page S2-6 para 2.5.1)</td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">h. Maximum Strength</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;">28 (min: 1)</td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">i. Location of Training</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.2 Part 2 - Course Training Outcomes</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. CTOs</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>        
                                    <td style="text-align:center;">Refer MSTAR 66 (CTO for CL 2 should be 6 excluding the attitude statement).</td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Level</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">c. Attitude Statement</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>  
                                    <td style="text-align:center;"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.3 Cross-reference of Training Specification CTOs to Training Sessions</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. Training Sessions</td>  
                                    <td style="text-align:center;" class="text-danger">C</td>        
                                    <td style="text-align:center;">
                                    </td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Course Training Outcomee</td>  
                                    <td style="text-align:center;" class="text-primary">N</td>        
                                    <td style="text-align:center;">Refer checklist 1.2a.</td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.4 Cross-reference of Training Sessions to Airworthiness Regulations</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. Regulation / Standard</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>        
                                    <td style="text-align:center;">
                                        Page S1 - 6: <br>
                                        a. Para 2. 145.A.35 Certifying Staff, S1,1pePa'i58F Staff & Support Staff.<br>
                                        b. Para 3. 145.A.40 Equipment, Tools & Materiel.<br>
                                        c. Para 4. 145.A.42 Acceptance of Components.<br>
                                        d. Para 7. 145.A.55 Maintenance and Airworthiness Review Records.<br>
                                        e. Para 9. 145.A.300 147.A.300.<br>
                                        f. Para 10. 145.A.305 147.A.305.<br>
                                        g. Module 4 should remark on all MSTAR regulations.
                                    </td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Training Module</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>1.5 Training Levels Ascribed Course Training Outcome</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. Training Level</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Level of Performance</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">c. Supervision Required</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">d. After Completing the Course, The Trainee Can</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-5">

                <div class="d-flex justify-content-center text-align-center mb-5">
                    <h5><b>Section 2 - Course Management Information</b></h5>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>2.1 Course Description</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">a. Course Aim</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">b. Course Location</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">c. Course Design Strategy</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                                <tr>
                                    <td style="text-align:center;">d. Entrant Qualification</td>  
                                    <td style="text-align:center;" class="text-primary">C</td>        
                                    <td style="text-align:center;"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-start text-align-start mb-5">
                        <h5><u><b>2.2 Training Module</b></u></h5>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="col-4">
                            <p class="w-70">Regulation</p>
                        </div>
                        <div class="col-8">
                            <p class="w-30"><span class="me-1">:</span></p>
                        </div>
                    </div>

                    <div>
                        <table class="table table-bordered col-12">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Description
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Comply
                                        </div>
                                    </th>
                                    <th>
                                        <div class="d-flex justify-content-center align-items-center">
                                            Remarks
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:center;">Training Module</td>  
                                    <td style="text-align:center;" class="text-danger">N</td>        
                                    <td style="text-align:center;">
                                        a. Total hours Module 4 should theory not include the revision and assessment.<br>
                                        b. Revision and assessment shall allocate in the Theoretical or Practical Assessment activity.<br>
                                        c. Replace SKA to KA.<br>
                                        d. Replace SPA to PA.
                                    </td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="my-5">

                <!--end ps1 content-->
                <div class="d-flex justify-content-center my-5">
                    <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside Curriculum checklist ---</h5>
                </div>

                <div class="col-12">
                    <table class="table table-bordered text-center">
                        <thead class="bg-light">
                        <tr>
                            <th scope="col"><b>Name & Signature</b></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>
                            <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                            <p>Mej Mohd Azlan bin Hashimi</p>
                            <p>PS 2 CES</p>
                            <p>12 February 2025</p>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

        </div>
                </div>
            </div>
        </div>

        <!--ps1 review-->
        <div class="row">
            <div class="col-12">

                <div class="card" id="ps1reworkreview" style="display:none;">
                    <div class="card-header bg-info">
                        PS1 - Review Confirmation
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs1.2" id="radio1.1.1" value="reviewed">
                                        <label class="form-check-label" for="radio1.1.1">Reviewed</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioPs1.2" id="radio1.2.1" value="rework">
                                        <label class="form-check-label" for="radio1.2.1">Rework</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="type_of_audit">IC No</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary" id="submitPs1.2">Submit</button>
                            </div>
                    </div>
                </div>

                <div class="card" id="ps1reworkview" style="display:none;">
                    <div class="card-header bg-info">
                        PS1 - Review Confirmation
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Comments</p></div>
                            <div class="col-8">
                                <p>
                                : Refer checklist, nil information on alternative, theoretical & practical location
                                </p>
                            </div>
                        </div>

                        <div class="d-flex my-5">
                            <div class="col-4"><p>Status</p></div>
                            <div class="col-8">
                                <span class="badge badge-success">Reviewed</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-bordered text-center">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Kol Lua Pei Ting</p>
                                    <p>PS 1 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!--director review-->
        <div class="row">
            <div class="col-12">

                <div class="card" id="directorreview" style="display:none;">
                    <div class="card-header bg-warning">
                        Director - Curriculum Approval
                    </div>
                    <div class="card-body py-4 px-5">
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="action_button">Action</label>
                                </div>
                                <div class="col-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioDirector" id="radio2.1" value="approved">
                                        <label class="form-check-label" for="radio2.1">Approved</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="radioDirector" id="radio2.2" value="decline">
                                        <label class="form-check-label" for="radio2.2">Decline</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>

                            <div class="d-flex my-5">
                                <div class="col-4">
                                    <label for="type_of_audit">IC No</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="type_of_audit" name="type_of_audit" class="form-control" placeholder="Enter your ic number (Etc: 3001234)">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary" id="submitDirector">Submit</button>
                            </div>
                    </div>
                </div>

                <div class="card" id="directorviewapproved" style="display:none;">
                    <div class="card-header bg-warning">
                        Director - Curriculum Checklist Approval
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Comments</p></div>
                            <div class="col-8">
                                <p>
                                : Refer checklist, nil information on alternative, theoretical & practical location
                                </p>
                            </div>
                        </div>

                        <div class="d-flex my-5">
                            <div class="col-4"><p>Status</p></div>
                            <div class="col-8">
                                <span class="badge badge-success">Reviewed</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-bordered text-center">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Kol Lua Pei Ting</p>
                                    <p>PS 1 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="card" id="directorviewdecline" style="display:none;">
                    <div class="card-header bg-warning">
                        Director - Curriculum Approval
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex my-5">
                            <div class="col-4"><p>Comments</p></div>
                            <div class="col-8">
                                <p>
                                : Refer checklist, nil information on alternative, theoretical & practical location
                                </p>
                            </div>
                        </div>

                        <div class="d-flex my-5">
                            <div class="col-4"><p>Status</p></div>
                            <div class="col-8">
                                <span class="badge badge-danger">Decline</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-bordered text-center">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Kol Lua Pei Ting</p>
                                    <p>PS 1 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--Timeline card-->
    <div class="col-3 notification main-timeline">
        <div class="card" id="">
            <div class="card-header bg-warning text-white">Timeline</div>
            <div class="card-body dark-timeline basic-timeline px-5 py-4">
                <ul id="timelineList"> 
                    <!---->
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    document.getElementById("submitAdmin").addEventListener("click", function() {
        var a = document.getElementById("docReview");
        var b = document.getElementById("admin-1");
        var c = document.getElementById("admin-2");
        a.style.display = "block";
        b.style.display = "none";
        c.style.display = "block";

        var timelineList = document.getElementById("timelineList");

        var newItem = document.createElement("li");
        newItem.classList.add("d-flex");

        newItem.innerHTML = `
            <div class="timeline-dot-primary" style="background-color: yellow;"></div>
            <div class="w-100 ms-3">
                <p class="d-flex justify-content-between mb-2">
                    <span class="date-content light-background">12 Feb 2025</span>
                </p>
                <h6 class="mb-2">Applicant's Document Submitted<span class="dot-notification"></span></h6>
                <p class="f-light mb-0">Admin</p>
            </div>
        `;

        timelineList.appendChild(newItem);
    });

    document.getElementById("submitAdmin3").addEventListener("click", function() {
        var a = document.getElementById("admin-3");
        var b = document.getElementById("admin-4");
        var c = document.getElementById("docReview4");
        a.style.display = "none";
        b.style.display = "block";
        c.style.display = 'block';

        var timelineList = document.getElementById("timelineList");

        var newItem = document.createElement("li");
        newItem.classList.add("d-flex");

        newItem.innerHTML = `
            <div class="timeline-dot-primary" style="background-color: yellow;"></div>
            <div class="w-100 ms-3">
                <p class="d-flex justify-content-between mb-2">
                    <span class="date-content light-background">12 Feb 2025</span>
                </p>
                <h6 class="mb-2">Applicant's Document Submitted<span class="dot-notification"></span></h6>
                <p class="f-light mb-0">Admin</p>
            </div>
        `;

        timelineList.appendChild(newItem);
    });

    document.getElementById("submitDocReview").addEventListener("click", function () {
        var selectedAction = document.querySelector('input[name="radio"]:checked')?.value;

        if (!selectedAction) {
            alert("Please select an action first.");
            return;
        }

        if (selectedAction === 'resubmit') {
            var a = document.getElementById("admin-3");
            var b = document.getElementById("docReview2");
            var c = document.getElementById("docReview");
            a.style.display = "block";
            b.style.display = "block";
            c.style.display = "none";

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-primary""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Resubmission requested<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                    <p class="f-light">PS 2 CES</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        } else if (selectedAction === 'approve') {
            var a = document.getElementById("mtoe1");
            var b = document.getElementById("docReview3");
            var c = document.getElementById("docReview");
            a.style.display = "block";
            b.style.display = 'block';
            c.style.display = 'none';

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-primary""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Applicants's document approved<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                    <p class="f-light">PS 2 CES</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        }
    });

    document.getElementById("submitDocReview2").addEventListener("click", function () {
        var selectedAction = document.querySelector('input[name="radioPs2"]:checked')?.value;

        if (!selectedAction) {
            alert("Please select an action first.");
            return;
        }

        if (selectedAction === 'resubmit') {

            alert("resubmit only allowed once for demo version");

        } else if (selectedAction === 'approve') {
            var a = document.getElementById("mtoe1");
            var b = document.getElementById("docReview4");
            var c = document.getElementById("docReview6");
            a.style.display = "block";
            b.style.display = 'none';
            c.style.display = 'block';

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-primary""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Applicant's Documents Approved<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                    <p class="f-light">PS 2 CES</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        }
    });

    document.getElementById("submitChecklist").addEventListener("click", function() {
        var a = document.getElementById("mtoeview");
        var b = document.getElementById("mtoe1");
        var c = document.getElementById("ps1review");

        a.style.display = "block";
        b.style.display = "none";
        c.style.display = "block";

        var timelineList = document.getElementById("timelineList");

        var newItem = document.createElement("li");
        newItem.classList.add("d-flex");

        newItem.innerHTML = `
            <div class="timeline-dot-primary""></div>
            <div class="w-100 ms-3">
                <p class="d-flex justify-content-between mb-2">
                    <span class="date-content light-background">12 Feb 2025</span>
                </p>
                <h6 class="mb-2">Curriculum Checklist submitted<span class="dot-notification"></span></h6>
                <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                <p class="f-light">PS 2 CES</p>
            </div>
        `;

        timelineList.appendChild(newItem);
    });

    document.getElementById("submitPs1").addEventListener("click", function() {
        var selectedAction = document.querySelector('input[name="radioPs1"]:checked')?.value;

        if (!selectedAction) {
            alert("Please select an action first.");
            return;
        }

        if (selectedAction === 'reviewed') {
            var a = document.getElementById("ps1review");
            var b = document.getElementById("ps1view");
            var c = document.getElementById("directorreview");

            a.style.display = "none";
            b.style.display = "block";
            c.style.display = "block";

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-info""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Curriculum Checklist Approved<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Lt Kol Lua Pei Ting</p>
                    <p class="f-light">PS 1 ATTR</p>
                </div>
            `;

            timelineList.appendChild(newItem);

        } else if (selectedAction === 'rework') {
            var a = document.getElementById("mtoerework");
            var b = document.getElementById("ps1viewrework");
            var c = document.getElementById("ps1review");

            a.style.display = "block";
            b.style.display = "block";
            c.style.display = "none";

                        var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-info""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Curriculum Checklist need rework<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Lt Kol Lua Pei Ting</p>
                    <p class="f-light">PS 1 ATTR</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        }
    });

    document.getElementById("submitRework").addEventListener("click", function() {
        var a = document.getElementById("mtoereworkview");
        var b = document.getElementById("ps1reworkreview");
        var c = document.getElementById("mtoerework");

        a.style.display = "block";
        b.style.display = "block";
        c.style.display = 'none'

        var timelineList = document.getElementById("timelineList");

        var newItem = document.createElement("li");
        newItem.classList.add("d-flex");

        newItem.innerHTML = `
            <div class="timeline-dot-primary""></div>
            <div class="w-100 ms-3">
                <p class="d-flex justify-content-between mb-2">
                    <span class="date-content light-background">12 Feb 2025</span>
                </p>
                <h6 class="mb-2">Curriculum Checklist Reworked<span class="dot-notification"></span></h6>
                <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                <p class="f-light">PS 2 CES</p>
            </div>
        `;

        timelineList.appendChild(newItem);
    });

    document.getElementById("submitPs1.2").addEventListener("click", function() {
        var selectedAction = document.querySelector('input[name="radioPs1.2"]:checked')?.value;

        if (!selectedAction) {
            alert("Please select an action first.");
            return;
        }

        if (selectedAction === 'reviewed') {
            var a = document.getElementById("ps1reworkreview");
            var b = document.getElementById("ps1reworkview");
            var c = document.getElementById("directorreview");

            a.style.display = "none";
            b.style.display = "block";
            c.style.display = "block";

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-info""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Curriculum Checklist Reviewed<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Lt Kol Lua Pei Ting</p>
                    <p class="f-light">PS 1 ATTR</p>
                </div>
            `;

            timelineList.appendChild(newItem);

        } else if (selectedAction === 'rework') {

            alert("resubmit only allowed once for demo version");

        }
    });

    document.getElementById("submitDirector").addEventListener("click", function() {
        var selectedAction = document.querySelector('input[name="radioDirector"]:checked')?.value;

        if (!selectedAction) {
            alert("Please select an action first.");
            return;
        }

        if (selectedAction === 'approved') {
            var a = document.getElementById("directorreview");
            var b = document.getElementById("directorviewapproved");

            a.style.display = "none";
            b.style.display = "block";

            var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-warning""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Curriculum Checklist Approved<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Kol Marzuki bin Ramli</p>
                    <p class="f-light">Pengarah TAQR</p>
                </div>
            `;

            timelineList.appendChild(newItem);

        } else if (selectedAction === 'decline') {

            var a = document.getElementById("directorreview");
            var b = document.getElementById("directorviewdecline");

            a.style.display = "none";
            b.style.display = "block";

                        var timelineList = document.getElementById("timelineList");

            var newItem = document.createElement("li");
            newItem.classList.add("d-flex");

            newItem.innerHTML = `
                <div class="timeline-dot-warning""></div>
                <div class="w-100 ms-3">
                    <p class="d-flex justify-content-between mb-2">
                        <span class="date-content light-background">12 Feb 2025</span>
                    </p>
                    <h6 class="mb-2">Curriculum Checklist Decline<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Kol Marzuki bin Ramli</p>
                    <p class="f-light">Pengarah TAQR</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        }
    });

JS);

?>


