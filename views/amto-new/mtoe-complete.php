<?php

use yii\helpers\Url;
?>

<div class="row">
    <div class="col-9">
        <!--1st row-->
        <div class="row">
            <div class="col-12">
                <div class="card"  id="admin-2">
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

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div>
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>PS2-MTOE Desktop Audit Checklist</div>
                                <button class="btn btn-square btn-success" onclick="window.open('<?= Yii::getAlias('@web') ?>/documents/TAQR/MTOE.pdf', '_blank')">
                                    <span class="me-2">Print</span> <i class="fa fa-print"></i>
                                </button>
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
                                <p class="w-30"><span class="me-1">:</span>Type / Task Training </p>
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

        <!--2nd Row-->
        <div class="row">
            <div class="col-12">
                <div class="card">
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


        <!--3rd Row-->
        <div class="row">
            <div class="col-12">
                <div class="card">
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
                                <span class="badge badge-success">Approved</span>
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
                                    <p>Kol Marzuki bin Ramli</p>
                                    <p>Pengarah TAQR</p>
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
    <div class="col-3 notification main-timeline">
            <div class="card">
                <div class="card-header bg-warning text-white">Timeline</div>
                <div class="card-body dark-timeline basic-timeline px-5 py-4">
                    <ul> 
                        <li class="d-flex">
                            <div class="timeline-dot-primary"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">12 Feb 2025</span>
                                </p>
                                <h6 class="mb-2">MTOE Checklist Submitted<span class="dot-notification"></span></h6>
                                <p class="f-light mb-0">Mej Mohd Azlan bin Hashimi</p>
                                <p class="f-light">PS 2 CES</p>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="timeline-dot-info"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">14 Feb 2025</span>
                                </p>
                                <h6 class="mb-2">MTOE Checklist Reviewed<span class="dot-notification"></span></h6>
                                <p class="f-light mb-0">Lt Kol Lua Pei Ting</p>
                                <p class="f-light">PS 1 ATTR</p>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="timeline-dot-warning"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">20 Feb 2025</span>
                                </p>
                                <h6 class="mb-2">MTOE checklist approved<span class="dot-notification"></span></h6>
                                <p class="f-light mb-0">Kol Marzuki bin Ramli</p>
                                <p class="f-light">Pengarah TAQR</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
    </div>
</div>