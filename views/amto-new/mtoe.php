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

        <!--ps2 mtoe checklist-->
        <div class="row">
            <div class="col-12">
                <div class="card" id="mtoe1" style="display: none;">
                    <div>
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>PS2-MTOE Desktop Audit Checklist</div>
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
                                        <label for="level_applied">Level Applied</label>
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
                                        <label for="equivalents_standard">Equivalents Standard</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="mtoe_reference">MTOE Reference</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="mtoe_reference" name="mtoe_reference" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="sponsor_letter">Sponsor Letter</label>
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
                                        <label for="mtoe_received">MTOE Received</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="date" id="mtoe_received" name="mtoe_received" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="desktop_audit_completed">Desktop Audit Completed</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="date" id="desktop_audit_completed" name="desktop_audit_completed" class="form-control">
                                    </div>
                                </div>
                            </div>

                        <!--Start ps1 content-->
                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 1-GENERAL</b></h5>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.1 Background Of Organisation</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Established</p>  
                                                <p>b. Services Providing</p>
                                                <p>c. Mission</p>
                                                <p>d. Vision</p>
                                                <p>e. correspondence address & Contact number</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio22">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                            
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.2 Purpose of MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply MSTAR 147</p>  
                                                    <p>b. Define training capability</p>
                                                    <p>c. Define organisation structure and composition</p>
                                                    <p>d. Define QMS</p>
                                                    <p>e. Provide detail references</p>
                                                    <p>f. Define scope and level of training</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.3 Management of this MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define on responsibility</p>  
                                                    <p>b. Define amendment approval by DGTA</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.4 Condition of Use</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define the MTOE proprietary</p>  
                                                    <p>b. Define MTOE does not conflict or supersede any DGTA or any relevant authorities</p>
                                                    <p>c. Define MTOE'S applicability</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.5 List of Abbreviations Used</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail list of abbreviations</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.6 Definitions</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail each definition</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.7 Level and Scope of Approved Training</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply to sponsor letter or contract (if applicable).</p>  
                                                    <p>b. Define level.</p>
                                                    <p>c. Define scope.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.8 Training Description</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training objective.</p>  
                                                    <p>b. Define target person.</p>
                                                    <p>c. Define training standard.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.9 Award and Retention of AMTO Certification</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training conducted comply with approved curriculum, MTOE, TIM & MSTAR 147.</p>  
                                                    <p>b. Subjected to compliance and surveillance audit.</p>
                                                    <p>c. Appropriate and adequate facilities and resources.</p>
                                                    <p>d. Availability of training aids and materials.</p>
                                                    <p>e. Retain and maintain facilities, resources, TSN, competency, and curriculum.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.10 Changes to AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define requirement to notify DGTA for approval.</p>  
                                                    <p>b. Submission of MSTAR Form 12.</p>
                                                    <p>c. Define QM responsibility to control & manage the changes.</p>
                                                    <p>d. Define MTOE amendment procedure reference as per para 2.10.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.11 Duration of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.12 Termination of AMTO Certification -->
                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.12 Termination of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.13 Exemptions (Deviation or Waivers) -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.13 Exemptions (Deviation or Waivers)</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define exemption, deviation, and waiver process.</p>
                                                <p>b. Apply for an exemption (Deviation or Waivers) from DGTA if unable to comply.</p>
                                                <p>c. Request for an exemption (Deviation or Waivers) shall be initiated by the Training Manager through QM.</p>
                                                <p>d. Acted in accordance with terms and conditions.</p>
                                                <p>e. Record of exemptions and non-applicable regulations shall be maintained.</p>
                                                <p>f. The list of requested exemptions shall be defined in Part 5 of this MTOE.</p>
                                                <p>g. Advise and update DGTA when the exemptions are no longer applied.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.14 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.14 Training, Examination & Certification Policy Statement</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. The privilege of delivering training under scope and level.</p>
                                                <p>b. Conducting the aircraft type training, examination standard and issue certification shall be in accordance with approved curriculum, MTOE, and TIM.</p>
                                                <p>c. Define certification of recognition.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 2 - ORGANISATION ON MANAGMENT</b></h5>
                        </div>

                        <!-- 2.1 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.1 Organisation Detail</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Objective established</p>
                                                <p>b. Main Customer</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 2.2 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.2 AMTO Facilities Addresses</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Main facilities location.</p>
                                                <p>b. Alternative facilities location.</p>
                                                <p>c. Theoretical class location.</p>
                                                <p>d. Practical session location.</p>
                                                <p>e. Facilities establish with SSM
                                                (commercial).</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center" style="margin-top: 200px; margin-bottom: 200px;">
                            <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside MTOE checklist ---</h5>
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

                <div class="card" id="mtoeview" style="display: none;">
                    <div>
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>PS2-MTOE Desktop Audit Checklist</div>
                                <button class="btn btn-square btn-success"><span class="me-2">Print</span> <i class="fa fa-print"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Type of Audit</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>Initial</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Organisation Name</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">: </span>Su-30MKM Aircraft System School No 12 Sqn</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Level Applied</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>Type / Task Training</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Scope Applied</p>
                            </div>
                            <div class="col-8">
                                <p><span>:</span>- Aeromechanical and Avionic</p>
                                <p>- Englne Ground Run </p>
                                <p>- Safety Equipment</p>
                                <p>- Ground Support Equipment</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Equivalents Standard</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>N/A</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">MTOE Reference</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>PU2516-001</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Sponsor Letter</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>Not required (current AMTO holder)</p>
                            </div>
                        </div>


                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Government of Malaysia Contract Number</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>N/A</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">MTOE Received</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>18 Nov 24</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Desktop Audit Completed</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>23 Dec 24</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-center text-align-center mb-4">
                            <h5>TABLE OF CONTENT</h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span>:</span></p>
                            </div>
                        </div>

                        <div>
                            <table class="table-bordered col-12">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                            <p>a. Transmittal Letter</p>  
                                            <p>b. List of effective pages</p>
                                            <p>c. Revision Records</p>
                                            <p>d. Distribution List</p>
                                            <p>e. Table Of Content</p>
                                            </div>
                                        </td> 
                                        <td>
                                            <div class="p-4 d-flex flex-column justify-content-center align-items-center">
                                            <p class="text-success">Yes (Complied)</p>  
                                            <p class="text-danger">No (Not Complied)</p>
                                            <p class="text-warning">N/A (Not Applicable)</p>
                                            <p class="text-warning">V (Need Verification)</p>
                                            <p class="text-success">Yes (Complied)</p>
                                            </div>
                                        </td>                           
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!--Start ps1 content-->
                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 1-GENERAL</b></h5>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.1 Background Of Organisation</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.A.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Established</p>  
                                                <p>b. Services Providing</p>
                                                <p>c. Mission</p>
                                                <p>d. Vision</p>
                                                <p>e. correspondence address & Contact number</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio22">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                    - lncorrect statement on level AMTO<br>
                                    - Refer checklist, nil statement forparac&d</p>
                                </div>
                            </div>
                        </div>
                            
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.2 Purpose of MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.A.740</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply MSTAR 147</p>  
                                                    <p>b. Define training capability</p>
                                                    <p>c. Define organisation structure and composition</p>
                                                    <p>d. Define QMS</p>
                                                    <p>e. Provide detail references</p>
                                                    <p>f. Define scope and level of training</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30 col-12"><span class="me-1">:</span>
                                    - Incorrect AMTO definition<br>
                                    - Standardise MSTAR reference<br>
                                    - Change Maintenance Authorising Office (MAO) to Engineering Authorising Office (EAO)</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.3 Management of this MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define on responsibility</p>  
                                                    <p>b. Define amendment approval by DGTA</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.4 Condition of Use</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define the MTOE proprietary</p>  
                                                    <p>b. Define MTOE does not conflict or supersede any DGTA or any relevant authorities</p>
                                                    <p>c. Define MTOE'S applicability</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Para 1.4.c, incorrect definition for AMTO</p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.5 List of Abbreviations Used</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail list of abbreviations</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Incorrect definition for AMTO & MSTAR<br>
                                        - Remove vertical black line at TTO abbreviation
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.6 Definitions</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail each definition</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Incorrect AMTO acronym definition in 'Auditor'
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.7 Level and Scope of Approved Training</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply to sponsor letter or contract (if applicable).</p>  
                                                    <p>b. Define level.</p>
                                                    <p>c. Define scope.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Amend title as per checklist<br>
                                        - Amend level & scope as mentioned in MSTAR 147<br>
                                        - Any requirement for refresher training?
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.8 Training Description</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training objective.</p>  
                                                    <p>b. Define target person.</p>
                                                    <p>c. Define training standard.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Para 1.8.a, reconfirm on statement MM, Ml/S with personnel requirement in MSTAR 145<br>
                                        - Para 1.8.f, combine CL 5 with list in para 1.8.e
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.9 Award and Retention of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training conducted comply with approved curriculum, MTOE, TIM & MSTAR 147.</p>  
                                                    <p>b. Subjected to compliance and surveillance audit.</p>
                                                    <p>c. Appropriate and adequate facilities and resources.</p>
                                                    <p>d. Availability of training aids and materials.</p>
                                                    <p>e. Retain and maintain facilities, resources, TSN, competency, and curriculum.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Para 1.9.a.(1), add TIM<br>
                                        - Refer checklist, nil information for para b & e
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.10 Changes to AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.150</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define requirement to notify DGTA for approval.</p>  
                                                    <p>b. Submission of MSTAR Form 12.</p>
                                                    <p>c. Define QM responsibility to control & manage the changes.</p>
                                                    <p>d. Define MTOE amendment procedure reference as per para 2.10.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Refer checklist, nil statement on para b<br>
                                        - Standardise MSTAR reference
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.11 Duration of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>AMC 747.A.15 (b) / 147.A.155</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                        - Refer checklist, nil information on provisional approval (para a) <br>
                                        - Para 1.11.b, incomplete statement (refer checklist para b)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.12 Termination of AMTO Certification -->
                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.12 Termination of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>AMC 147.A.10 (b)</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>:</p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.13 Exemptions (Deviation or Waivers) -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.13 Exemptions (Deviation or Waivers)</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>AMC 147.A.150</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define exemption, deviation, and waiver process.</p>
                                                <p>b. Apply for an exemption (Deviation or Waivers) from DGTA if unable to comply.</p>
                                                <p>c. Request for an exemption (Deviation or Waivers) shall be initiated by the Training Manager through QM.</p>
                                                <p>d. Acted in accordance with terms and conditions.</p>
                                                <p>e. Record of exemptions and non-applicable regulations shall be maintained.</p>
                                                <p>f. The list of requested exemptions shall be defined in Part 5 of this MTOE.</p>
                                                <p>g. Advise and update DGTA when the exemptions are no longer applied.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>- Amend para 1.13 title as per checklist.</p>
                                    <p>- Para 1.13.b and 1.13.c, amend statement to include "Exemption (Deviation or Waivers)".</p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.14 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.14 Training, Examination & Certification Policy Statement</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. The privilege of delivering training under scope and level.</p>
                                                <p>b. Conducting the aircraft type training, examination standard and issue certification shall be in accordance with approved curriculum, MTOE, and TIM.</p>
                                                <p>c. Define certification of recognition.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                        - Refer checklist, nil statement for para c. Certificate of recognition for student
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 2 - ORGANISATION ON MANAGMENT</b></h5>
                        </div>

                        <!-- 2.1 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.1 Organisation Detail</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Objective established</p>
                                                <p>b. Main Customer</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                    - Para 2.1.a, amend level statement (type/task training)
                                    </p>
                                    <p>
                                    - Para 2.1.b, recheck on 'Competence of Certif ication' statement
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 2.2 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.2 AMTO Facilities Addresses</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Main facilities location.</p>
                                                <p>b. Alternative facilities location.</p>
                                                <p>c. Theoretical class location.</p>
                                                <p>d. Practical session location.</p>
                                                <p>e. Facilities establish with SSM
                                                (commercial).</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                    : Refer checklist, nil information on alternative, theoretical & practical location
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!--end ps1 content-->
                        <div class="d-flex justify-content-center my-5">
                            <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside MTOE checklist ---</h5>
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

                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="desktop_audit_completed">Appointed Officer (PS2)</label>
                                </div>
                                <div class="col-8">
                                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()" fdprocessedid="ynjv28">
                                        <option>-</option>
                                        <option>PS2 CES - Mej Mohd Azlan Bin Hashimi (373819)</option>
                                        <option>PS2 CES - Lt Kdr Mohd Faizal Bin halim (N/40632)</option>
                                        <option>PS2 TPL - Mej Wan Nurdiana Binti Wan Yusoff (374045)</option>
                                    </select>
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
                                <div>PS2-MTOE Desktop Audit Checklist (Rework)</div>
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
                                            <option>Rejimen 883 Ad Hoc</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="level_applied">Level Applied</label>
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
                                        <label for="equivalents_standard">Equivalents Standard</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="equivalents_standard" name="equivalents_standard" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="mtoe_reference">MTOE Reference</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="text" id="mtoe_reference" name="mtoe_reference" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="sponsor_letter">Sponsor Letter</label>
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
                                        <label for="mtoe_received">MTOE Received</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="date" id="mtoe_received" name="mtoe_received" class="form-control">
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <div class="col-4">
                                        <label for="desktop_audit_completed">Desktop Audit Completed</label>
                                    </div>
                                    <div class="col-8">
                                        <input type="date" id="desktop_audit_completed" name="desktop_audit_completed" class="form-control">
                                    </div>
                                </div>
                            </div>

                        <!--Start ps1 content-->
                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 1-GENERAL</b></h5>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.1 Background Of Organisation</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Established</p>  
                                                <p>b. Services Providing</p>
                                                <p>c. Mission</p>
                                                <p>d. Vision</p>
                                                <p>e. correspondence address & Contact number</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio22">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="">
                                                        <label class="form-check-label" for="radio22">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                            
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.2 Purpose of MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply MSTAR 147</p>  
                                                    <p>b. Define training capability</p>
                                                    <p>c. Define organisation structure and composition</p>
                                                    <p>d. Define QMS</p>
                                                    <p>e. Provide detail references</p>
                                                    <p>f. Define scope and level of training</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.3 Management of this MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define on responsibility</p>  
                                                    <p>b. Define amendment approval by DGTA</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.4 Condition of Use</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define the MTOE proprietary</p>  
                                                    <p>b. Define MTOE does not conflict or supersede any DGTA or any relevant authorities</p>
                                                    <p>c. Define MTOE'S applicability</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.5 List of Abbreviations Used</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail list of abbreviations</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.6 Definitions</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail each definition</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.7 Level and Scope of Approved Training</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply to sponsor letter or contract (if applicable).</p>  
                                                    <p>b. Define level.</p>
                                                    <p>c. Define scope.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.8 Training Description</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training objective.</p>  
                                                    <p>b. Define target person.</p>
                                                    <p>c. Define training standard.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.9 Award and Retention of AMTO Certification</b></u></h5>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training conducted comply with approved curriculum, MTOE, TIM & MSTAR 147.</p>  
                                                    <p>b. Subjected to compliance and surveillance audit.</p>
                                                    <p>c. Appropriate and adequate facilities and resources.</p>
                                                    <p>d. Availability of training aids and materials.</p>
                                                    <p>e. Retain and maintain facilities, resources, TSN, competency, and curriculum.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.10 Changes to AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define requirement to notify DGTA for approval.</p>  
                                                    <p>b. Submission of MSTAR Form 12.</p>
                                                    <p>c. Define QM responsibility to control & manage the changes.</p>
                                                    <p>d. Define MTOE amendment procedure reference as per para 2.10.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.11 Duration of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.12 Termination of AMTO Certification -->
                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.12 Termination of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.13 Exemptions (Deviation or Waivers) -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.13 Exemptions (Deviation or Waivers)</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define exemption, deviation, and waiver process.</p>
                                                <p>b. Apply for an exemption (Deviation or Waivers) from DGTA if unable to comply.</p>
                                                <p>c. Request for an exemption (Deviation or Waivers) shall be initiated by the Training Manager through QM.</p>
                                                <p>d. Acted in accordance with terms and conditions.</p>
                                                <p>e. Record of exemptions and non-applicable regulations shall be maintained.</p>
                                                <p>f. The list of requested exemptions shall be defined in Part 5 of this MTOE.</p>
                                                <p>g. Advise and update DGTA when the exemptions are no longer applied.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 1.14 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.14 Training, Examination & Certification Policy Statement</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. The privilege of delivering training under scope and level.</p>
                                                <p>b. Conducting the aircraft type training, examination standard and issue certification shall be in accordance with approved curriculum, MTOE, and TIM.</p>
                                                <p>c. Define certification of recognition.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 2 - ORGANISATION ON MANAGMENT</b></h5>
                        </div>

                        <!-- 2.1 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.1 Organisation Detail</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Objective established</p>
                                                <p>b. Main Customer</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 2.2 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.2 AMTO Facilities Addresses</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="Regulation">Regulation</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" id="Regulation" name="Regulation" class="form-control">
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Main facilities location.</p>
                                                <p>b. Alternative facilities location.</p>
                                                <p>c. Theoretical class location.</p>
                                                <p>d. Practical session location.</p>
                                                <p>e. Facilities establish with SSM
                                                (commercial).</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true">
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2">
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3">
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4">
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <label for="scope_applied">Comments</label>
                                </div>
                                <div class="col-8">
                                    <textarea id="scope_applied" name="scope_applied" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center" style="margin-top: 200px; margin-bottom: 200px;">
                            <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside MTOE checklist ---</h5>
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
                    </div>
                </div>

                <div class="card" id="mtoereworkview" style="display: none;">
                    <div>
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>PS2-MTOE Desktop Audit Checklist</div>
                                <button class="btn btn-square btn-success"><span class="me-2">Print</span> <i class="fa fa-print"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body py-4 px-5">
                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Type of Audit</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>Initial</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Organisation Name</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">: </span>Su-30MKM Aircraft System School No 12 Sqn</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Level Applied</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>lype/ lask I rarnrng</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Scope Applied</p>
                            </div>
                            <div class="col-8">
                                <p><span>:</span>- Aeromechanical and Avionic</p>
                                <p>- Englne Ground Run </p>
                                <p>- Safety Equipment</p>
                                <p>- Ground Support Equipment</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Equivalents Standard</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>N/A</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">MTOE Reference</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>PU2516-001</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Sponsor Letter</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>Not required (current AMTO holder)</p>
                            </div>
                        </div>


                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Government of Malaysia Contract Number</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>N/A</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">MTOE Received</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>18 Nov 24</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Desktop Audit Completed</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span class="me-1">:</span>23 Dec 24</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-center text-align-center mb-4">
                            <h5>TABLE OF CONTENT</h5>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="col-5">
                                <p class="w-70">Regulation</p>
                            </div>
                            <div class="col-8">
                                <p class="w-30"><span>:</span></p>
                            </div>
                        </div>

                        <div>
                            <table class="table-bordered col-12">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                            <p>a. Transmittal Letter</p>  
                                            <p>b. List of effective pages</p>
                                            <p>c. Revision Records</p>
                                            <p>d. Distribution List</p>
                                            <p>e. Table Of Content</p>
                                            </div>
                                        </td> 
                                        <td>
                                            <div class="p-4 d-flex flex-column justify-content-center align-items-center">
                                            <p class="text-success">Yes (Complied)</p>  
                                            <p class="text-danger">No (Not Complied)</p>
                                            <p class="text-warning">N/A (Not Applicable)</p>
                                            <p class="text-warning">V (Need Verification)</p>
                                            <p class="text-success">Yes (Complied)</p>
                                            </div>
                                        </td>                           
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!--Start ps1 content-->
                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 1-GENERAL</b></h5>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.1 Background Of Organisation</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.A.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Established</p>  
                                                <p>b. Services Providing</p>
                                                <p>c. Mission</p>
                                                <p>d. Vision</p>
                                                <p>e. correspondence address & Contact number</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio22">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio22" type="radio" name="radio1" value="option1" checked="" disabled>
                                                        <label class="form-check-label" for="radio22">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                    - lncorrect statement on level AMTO<br>
                                    - Refer checklist, nil statement forparac&d</p>
                                </div>
                            </div>
                        </div>
                            
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.2 Purpose of MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.A.740</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply MSTAR 147</p>  
                                                    <p>b. Define training capability</p>
                                                    <p>c. Define organisation structure and composition</p>
                                                    <p>d. Define QMS</p>
                                                    <p>e. Provide detail references</p>
                                                    <p>f. Define scope and level of training</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30 col-12"><span class="me-1">:</span>
                                    - Incorrect AMTO definition<br>
                                    - Standardise MSTAR reference<br>
                                    - Change Maintenance Authorising Office (MAO) to Engineering Authorising Office (EAO)</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.3 Management of this MTOE</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define on responsibility</p>  
                                                    <p>b. Define amendment approval by DGTA</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.4 Condition of Use</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define the MTOE proprietary</p>  
                                                    <p>b. Define MTOE does not conflict or supersede any DGTA or any relevant authorities</p>
                                                    <p>c. Define MTOE'S applicability</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>Para 1.4.c, incorrect definition for AMTO</p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.5 List of Abbreviations Used</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail list of abbreviations</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Incorrect definition for AMTO & MSTAR<br>
                                        - Remove vertical black line at TTO abbreviation
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.6 Definitions</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Detail each definition</p>  
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Incorrect AMTO acronym definition in 'Auditor'
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.7 Level and Scope of Approved Training</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Comply to sponsor letter or contract (if applicable).</p>  
                                                    <p>b. Define level.</p>
                                                    <p>c. Define scope.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Amend title as per checklist<br>
                                        - Amend level & scope as mentioned in MSTAR 147<br>
                                        - Any requirement for refresher training?
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.8 Training Description</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training objective.</p>  
                                                    <p>b. Define target person.</p>
                                                    <p>c. Define training standard.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Para 1.8.a, reconfirm on statement MM, Ml/S with personnel requirement in MSTAR 145<br>
                                        - Para 1.8.f, combine CL 5 with list in para 1.8.e
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.9 Award and Retention of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.140</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define training conducted comply with approved curriculum, MTOE, TIM & MSTAR 147.</p>  
                                                    <p>b. Subjected to compliance and surveillance audit.</p>
                                                    <p>c. Appropriate and adequate facilities and resources.</p>
                                                    <p>d. Availability of training aids and materials.</p>
                                                    <p>e. Retain and maintain facilities, resources, TSN, competency, and curriculum.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Para 1.9.a.(1), add TIM<br>
                                        - Refer checklist, nil information for para b & e
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.10 Changes to AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>147.4.150</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                    <p>a. Define requirement to notify DGTA for approval.</p>  
                                                    <p>b. Submission of MSTAR Form 12.</p>
                                                    <p>c. Define QM responsibility to control & manage the changes.</p>
                                                    <p>d. Define MTOE amendment procedure reference as per para 2.10.</p>
                                                </div>
                                            </td> 
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>                        
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5">
                                    <p class="w-70">Comments</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>
                                        - Refer checklist, nil statement on para b<br>
                                        - Standardise MSTAR reference
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.11 Duration of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5">
                                    <p class="w-70">Regulation</p>
                                </div>
                                <div class="col-8">
                                    <p class="w-30"><span class="me-1">:</span>AMC 747.A.15 (b) / 147.A.155</p>
                                </div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                        - Refer checklist, nil information on provisional approval (para a) <br>
                                        - Para 1.11.b, incomplete statement (refer checklist para b)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.12 Termination of AMTO Certification -->
                        <div>
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.12 Termination of AMTO Certification</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>AMC 147.A.10 (b)</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define Letter of Maintenance Training Authority (LMTA) for provisional approval & AMTO certification.</p>
                                                <p>b. State upon surrender or revocation, the approval shall be returned to the DGTA.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-5"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>:</p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.13 Exemptions (Deviation or Waivers) -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.13 Exemptions (Deviation or Waivers)</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>AMC 147.A.150</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Define exemption, deviation, and waiver process.</p>
                                                <p>b. Apply for an exemption (Deviation or Waivers) from DGTA if unable to comply.</p>
                                                <p>c. Request for an exemption (Deviation or Waivers) shall be initiated by the Training Manager through QM.</p>
                                                <p>d. Acted in accordance with terms and conditions.</p>
                                                <p>e. Record of exemptions and non-applicable regulations shall be maintained.</p>
                                                <p>f. The list of requested exemptions shall be defined in Part 5 of this MTOE.</p>
                                                <p>g. Advise and update DGTA when the exemptions are no longer applied.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>- Amend para 1.13 title as per checklist.</p>
                                    <p>- Para 1.13.b and 1.13.c, amend statement to include "Exemption (Deviation or Waivers)".</p>
                                </div>
                            </div>
                        </div>

                        <!-- 1.14 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>1.14 Training, Examination & Certification Policy Statement</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. The privilege of delivering training under scope and level.</p>
                                                <p>b. Conducting the aircraft type training, examination standard and issue certification shall be in accordance with approved curriculum, MTOE, and TIM.</p>
                                                <p>c. Define certification of recognition.</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                        - Refer checklist, nil statement for para c. Certificate of recognition for student
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <div class="d-flex justify-content-center text-align-center mb-5">
                            <h5><b>PART 2 - ORGANISATION ON MANAGMENT</b></h5>
                        </div>

                        <!-- 2.1 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.1 Organisation Detail</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Objective established</p>
                                                <p>b. Main Customer</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                    - Para 2.1.a, amend level statement (type/task training)
                                    </p>
                                    <p>
                                    - Para 2.1.b, recheck on 'Competence of Certif ication' statement
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 2.2 Training, Examination & Certification Policy Statement -->
                        <div class="my-5">
                            <div class="d-flex justify-content-start text-align-start mb-5">
                                <h5><u><b>2.2 AMTO Facilities Addresses</b></u></h5>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="col-5"><p>Regulation</p></div>
                                <div class="col-8"><p><span class="me-1">:</span>147.A.140</p></div>
                            </div>

                            <div>
                                <table class="table-bordered col-12">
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4 d-flex flex-column justify-content-start align-items-start">
                                                <p>a. Main facilities location.</p>
                                                <p>b. Alternative facilities location.</p>
                                                <p>c. Theoretical class location.</p>
                                                <p>d. Practical session location.</p>
                                                <p>e. Facilities establish with SSM
                                                (commercial).</p>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center flex-row">
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio1" type="radio" name="radio1" value="option1" checked="true" disabled>
                                                        <label class="form-check-label" for="radio1">Yes</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio2" type="radio" name="radio1" value="option2" disabled>
                                                        <label class="form-check-label" for="radio2">No</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio3" type="radio" name="radio1" value="option3" disabled>
                                                        <label class="form-check-label" for="radio3">V</label>
                                                    </div>
                                                    <div class="form-check radio radio-secondary me-2">
                                                        <input class="form-check-input" id="radio4" type="radio" name="radio1" value="option4" disabled>
                                                        <label class="form-check-label" for="radio4">N/A</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex mt-4">
                                <div class="col-4"><p>Comments</p></div>
                                <div class="col-8">
                                    <p>
                                    : Refer checklist, nil information on alternative, theoretical & practical location
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5">

                        <!--end ps1 content-->
                        <div class="d-flex justify-content-center my-5">
                            <h5 class="fw-bold text-danger">--- Remaining checklist as per content inside MTOE checklist ---</h5>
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

                            
                            <div class="d-flex mb-4">
                                <div class="col-4">
                                    <label for="desktop_audit_completed">Appointed Officer (PS2)</label>
                                </div>
                                <div class="col-8">
                                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()" fdprocessedid="ynjv28">
                                        <option>-</option>
                                        <option>PS2 CES - Mej Mohd Azlan Bin Hashimi (373819)</option>
                                        <option>PS2 CES - Lt Kdr Mohd Faizal Bin halim (N/40632)</option>
                                        <option>PS2 TPL - Mej Wan Nurdiana Binti Wan Yusoff (374045)</option>
                                    </select>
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
                        Director - MTOE Approval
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
                        Director - MTOE Approval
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
                        Director - MTOE Approval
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
                <h6 class="mb-2">MTOE Checklist submitted<span class="dot-notification"></span></h6>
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
                    <h6 class="mb-2">MTOE Checklist Approved<span class="dot-notification"></span></h6>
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
                    <h6 class="mb-2">MTOE Checklist need rework<span class="dot-notification"></span></h6>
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
                <h6 class="mb-2">MTOE Checklist Reworked<span class="dot-notification"></span></h6>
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
                    <h6 class="mb-2">MTOE Checklist Reviewed<span class="dot-notification"></span></h6>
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
                    <h6 class="mb-2">MTOE Checklist Approved<span class="dot-notification"></span></h6>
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
                    <h6 class="mb-2">MTOE Checklist Decline<span class="dot-notification"></span></h6>
                    <p class="f-light mb-0">Kol Marzuki bin Ramli</p>
                    <p class="f-light">Pengarah TAQR</p>
                </div>
            `;

            timelineList.appendChild(newItem);
        }
    });

JS);

?>


