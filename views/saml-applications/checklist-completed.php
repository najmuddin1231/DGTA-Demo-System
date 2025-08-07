<?php

use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this  yii\web\View */
/* @var $app   app\models\SamlApplications */
/* @var $check app\models\Checklist */
?>

<div class="saml-evaluation-checklist">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Evaluation On Application For A Grant Of Licensing</h1>
            <div class="d-flex gap-2">
                <a href="<?= Yii::getAlias('@web') ?>/documents/TAQR/saml-checklist.pdf" target="_blank" class="btn btn-success">Print</a>
                <a href="javascript:history.back()" class="btn btn-secondary">Back</a>
            </div>
        </div>
        <div class="card-body">

            <!-- Main Tabs -->
            <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="ref-tab" data-bs-toggle="tab" href="#ref" role="tab">Reference</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="eval-area-tab" data-bs-toggle="tab" href="#eval-area" role="tab">Evaluation Area</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="table1-tab" data-bs-toggle="tab" href="#table1-main" role="tab">Table 1</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="findings-tab" data-bs-toggle="tab" href="#findings" role="tab">Evaluation Findings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="declaration-tab" data-bs-toggle="tab" href="#declaration" role="tab">Evaluation Declarations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="resolution-tab" data-bs-toggle="tab" href="#resolution" role="tab">BoSTA-SAML Resolution</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="limitation-tab" data-bs-toggle="tab" href="#limitation" role="tab">Limitation</a>
                </li>
            </ul>

            <!-- Main Tab Content -->
            <div class="tab-content">

                <!-- Reference -->
                <div class="tab-pane fade show active" id="ref" role="tabpanel">
                    <h4 class="mb-4">Reference</h4>
                    <?= Html::label('Is this application submitted under:', 'reference_type') ?>
                    <?= Html::radioList(
                        'reference_type',
                        'mstar',      // ← the value you want pre-checked
                        [
                            'mstar'    => 'MSTAR 66',
                            'taact004' => 'TAAC-T-004',
                        ],
                        [
                            'itemOptions'  => [
                                'class'    => 'form-check-input me-2',
                                'required' => true,
                            ],
                            'labelOptions' => ['class' => 'form-check-label me-4'],
                            'separator'    => '<br>',
                        ]
                    ) ?>
                </div>

                <!-- Evaluation Area -->
                <div class="tab-pane fade" id="eval-area" role="tabpanel">
                    <ul class="nav nav-tabs mb-3">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#sectionA" title="Application & Issue">A</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionB" title="Evidence of Documents">B</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionC" title="Basic Knowledge">C</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionD" title="Experience">D</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionE" title="Type Training">E</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionF" title="Conversion">F</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionG" title="Removed Limitation">G</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#sectionH" title="Continuity">H</a></li>
                    </ul>

                    <div class="tab-content">
                        <!-- Section A -->
                        <?php

                        $applications = [
                            'form19A' => 'MSTAR Form 19A - Application For Module Examinations.',
                            'form19B' => 'MSTAR Form 19B - Application For Licensing.',
                            'form19C' => 'MSTAR Form 19C - Personnel Resume.',
                            'form19D' => 'MSTAR Form 19D - Application For Licence Renewal.',
                            'form19E' => 'MSTAR Form 19E - Application For Replacement of Licensing.',
                            'form19F' => 'MSTAR Form 19F - Application for Update of Personal Particular.'
                        ];

                        // possible statuses and random remarks
                        $statuses       = ['Y', 'N', 'NA'];
                        $remarksOptions = [
                            'Complies as expected.',
                            'Does not comply.',
                            'Not applicable.',
                            'Minor issue noted.',
                            'Requires follow-up.',
                            'OK on inspection.',
                        ];

                        $index = 1;
                        ?>

                        <div class="tab-pane fade show active" id="sectionA" role="tabpanel">
                            <h4 class="mb-4">A. Application & Issue</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Description</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($applications as $field => $desc): ?>
                                        <?php
                                        // pick a random status and remark
                                        $randomStatus = $statuses[array_rand($statuses)];
                                        $randomRemark = $remarksOptions[array_rand($remarksOptions)];
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $index ?>.</td>
                                            <td><?= Html::encode($desc) ?></td>

                                            <?php if ($index === 1): ?>
                                                <td class="text-center" rowspan="<?= count($applications) ?>">
                                                    66.A.10<br>PART 4<br>CHAPTER 1
                                                </td>
                                            <?php endif; ?>

                                            <td>
                                                <?= Html::dropDownList(
                                                    $field . '_status',
                                                    $randomStatus,
                                                    [
                                                        'Y'  => 'Y',
                                                        'N'  => 'N',
                                                        'NA' => 'N/A',
                                                    ],
                                                    ['class' => 'form-select']
                                                ) ?>
                                            </td>
                                            <td>
                                                <?= Html::textInput(
                                                    $field . '_remarks',
                                                    $randomRemark,
                                                    ['class' => 'form-control']
                                                ) ?>
                                            </td>
                                        </tr>
                                    <?php $index++;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Section B -->
                        <div class="tab-pane fade" id="sectionB">
                            <h4 class="mb-4">B. Evidence of Documents</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Evidence Of Documents</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Row 1
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">1.</td>
                                        <td>Sponsor Letter from MSTAR-145 Quality Manager.</td>
                                        <td rowspan="2" class="text-center align-middle">
                                            66.A.15 (a) 6<br>66.A.15 (b) 6
                                        </td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'sponsorLetter',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'sponsorLetter_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 2
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">2.</td>
                                        <td>
                                            A copy of NRIC/Passport.<br>
                                            <span class="ms-3">(a) At least 21 years of age.</span>
                                        </td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'nricCopy',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'nricCopy_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 3
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">3.</td>
                                        <td>
                                            Basic Training Certification and Transcript:
                                            <ul class="mb-0">
                                                <li>(a) Basic knowledge training.</li>
                                                <li>(b) Skill worker training.</li>
                                                <li>(c) Non-technical training.</li>
                                                <li>(d) Military aviation training.</li>
                                                <li>(e) Civil apprenticeships training.</li>
                                                <li>(f) Degree in engineering.</li>
                                            </ul>
                                        </td>
                                        <td class="text-center align-middle">66.A.1</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'basicCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'basicCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 4
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">4.</td>
                                        <td>Basic Examination Standard Certification.</td>
                                        <td class="text-center">66.A.15 (b) 5</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'basicExamCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'basicExamCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 5
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">5.</td>
                                        <td>
                                            Conversion / extension / removal limitation / addition category or sub-categories Basic Training certification.
                                        </td>
                                        <td class="text-center">
                                            66.A.25<br>66.A.70<br>66.A.52<br>66.A.50
                                        </td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'conversionBasicCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'conversionBasicCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 6
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">6.</td>
                                        <td>
                                            Conversion / Extension / removal limitation Modules Examination Standard Certification.
                                        </td>
                                        <td class="text-center">
                                            66.A.25<br>66.A.70<br>66.A.52<br>66.A.50
                                        </td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'conversionExamCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'conversionExamCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 7
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">7.</td>
                                        <td>Schedule of experience record.</td>
                                        <td class="text-center">AMC 66.A.45 (e)</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'experienceSchedule',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'experienceSchedule_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 8
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">8.</td>
                                        <td>6 months practical experience for removal limitation.</td>
                                        <td class="text-center">66.A.50</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'practicalExp',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'practicalExp_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 9
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">9.</td>
                                        <td>
                                            Aircraft Type Training and Examination Certification:
                                            <ul class="mb-0 ps-3">
                                                <li>CL 1 General Familiarization</li>
                                                <li>CL 2 Service &amp; Ground Handling</li>
                                                <li>CL 3 Line &amp; Base Maintenance</li>
                                                <li>CL 4 Supervisor</li>
                                                <li>CL 5 Licence Aviation Engineer</li>
                                            </ul>
                                        </td>
                                        <td class="text-center">66.A.45</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'typeTrainingCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'typeTrainingCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 10
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">10.</td>
                                        <td>Refresher Certification.</td>
                                        <td class="text-center">TAAC-T-004</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'refresherCert',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'refresherCert_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 11
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">11.</td>
                                        <td>On Job Training Evidence (Logbook).</td>
                                        <td class="text-center">66.A.30<br>66.A.50</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'logbookEvidence',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'logbookEvidence_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 12
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">12.</td>
                                        <td>A copy of SAML for renewal / conversion / extension / suspension.</td>
                                        <td class="text-center">R 74 – c.<br>pg C7 – 3.b. (8)</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'samlCopy',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'samlCopy_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 13
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">13.</td>
                                        <td>
                                            Category LAE:
                                            <ul class="mb-0 ps-3">
                                                <li>(a) Degree in engineering</li>
                                                <li>(b) Sponsor by SAO</li>
                                            </ul>
                                        </td>
                                        <td class="text-center">66.A.15 (a) 2<br>66.A.15 (a) 7</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'categoryLAE',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'categoryLAE_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 14
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">14.</td>
                                        <td>Coloured passport photograph (white background).</td>
                                        <td class="text-center">Form 19B</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'passportPhoto',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'passportPhoto_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 15
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">15.</td>
                                        <td>MSTAR-145 AMO authorisation certification / Approval Holder.</td>
                                        <td class="text-center">66.A.10</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'amoAuth',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'amoAuth_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 16
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">16.</td>
                                        <td>
                                            Confirmation letter from MSTAR-145 on maintenance experience.<br>
                                            Police Report (for replacement) if applicable.
                                        </td>
                                        <td class="text-center">66.A.10<br>Form 19B<br>Form 19E</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'confirmationLetter',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'confirmationLetter_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Row 17
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center">17.</td>
                                        <td>Police Report (For replacement) if applicable</td>
                                        <td class="text-center">66.A.10<br>Form 19E</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'policeReport_status',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'policeReport_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <?php

                        // First 3 rows data
                        $firstRows = [
                            ['modExamStd',     'Appropriate subject modules basic examination standard.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                            ['modCourseEquiv', 'Appropriate subject course taken equivalent to modules basic knowledge standard.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                            ['militaryModules', 'Military specific System modules M50 to M55.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (h)'],
                        ];

                        // Last 3 rows data
                        $finalRows = [
                            ['partialCredit',   'Full or partial credit approval on basic knowledge examination.',      '66.A.25 (d)'],
                            ['bridgingLAE',     'Bridging Basic Training for Category LAE.',                         '66.A.25 (g)'],
                            ['subcatModules',   'Subcategories additional modules examination.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                        ];

                        $index = 1;
                        ?>

                        <!-- Section C -->
                        <div class="tab-pane fade" id="sectionC">
                            <h4 class="mb-4">C. Basic Knowledge Requirements</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Basic Knowledge Requirements</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($firstRows as list($field, $desc, $ref)):
                                        $status = $statuses[array_rand($statuses)];
                                        $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $index ?>.</td>
                                            <td><?= $desc ?></td>
                                            <td class="text-center"><?= $ref ?></td>
                                            <td>
                                                <?= Html::dropDownList(
                                                    "{$field}_status",
                                                    $status,
                                                    ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                    ['class' => 'form-select']
                                                ) ?>
                                            </td>
                                            <td>
                                                <?= Html::textInput(
                                                    "{$field}_remarks",
                                                    $remark,
                                                    ['class' => 'form-control']
                                                ) ?>
                                            </td>
                                        </tr>
                                    <?php $index++;
                                    endforeach; ?>

                                    <!-- Row 4: Exam validity dates -->
                                    <?php $status = $statuses[array_rand($statuses)]; ?>
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Basic examinations passed within 10 years.</td>
                                        <td class="text-center">66.A.25 (c)</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'examValidity_status',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <div class="row">
                                                <div class="col mb-2">
                                                    <?= Html::label('First Exam:', 'examValidity_first', ['class' => 'form-label small']) ?>
                                                    <?= Html::input('date', 'examValidity_first', '', ['class' => 'form-control']) ?>
                                                </div>
                                                <div class="col">
                                                    <?= Html::label('Last Exam:', 'examValidity_last', ['class' => 'form-label small']) ?>
                                                    <?= Html::input('date', 'examValidity_last', '', ['class' => 'form-control']) ?>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Row 5: Subjective exam -->
                                    <?php
                                    $status = $statuses[array_rand($statuses)];
                                    $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Module M07, M09 and M10 subjective examination paper.</td>
                                        <td class="text-center">AMC 66.A.25 3</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'subjectiveM07M09M10_status',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput(
                                                'subjectiveM07M09M10_remarks',
                                                $remark,
                                                ['class' => 'form-control']
                                            ) ?>
                                        </td>
                                    </tr>

                                    <!-- Row 6: MCQ exam dates -->
                                    <?php $status = $statuses[array_rand($statuses)]; ?>
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Module M09 and M10 MCQ examination valid for 5 years.</td>
                                        <td class="text-center">AMC 66.A.25 4</td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'mcqM09M10_status',
                                                $status,
                                                ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                ['class' => 'form-select']
                                            ) ?>
                                        </td>
                                        <td>
                                            <div class="row">
                                                <div class="col mb-2">
                                                    <?= Html::label('Exam Date:', 'mcqM09M10_exam', ['class' => 'form-label small']) ?>
                                                    <?= Html::input('date', 'mcqM09M10_exam', '', ['class' => 'form-control']) ?>
                                                </div>
                                                <div class="col">
                                                    <?= Html::label('Due Date:', 'mcqM09M10_due', ['class' => 'form-label small']) ?>
                                                    <?= Html::input('date', 'mcqM09M10_due', '', ['class' => 'form-control']) ?>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <?php foreach ($finalRows as list($field, $desc, $ref)):
                                        $status = $statuses[array_rand($statuses)];
                                        $remark = $remarksOptions[array_rand($remarksOptions)];
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $index ?>.</td>
                                            <td><?= $desc ?></td>
                                            <td class="text-center"><?= $ref ?></td>
                                            <td>
                                                <?= Html::dropDownList(
                                                    "{$field}_status",
                                                    $status,
                                                    ['Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'],
                                                    ['class' => 'form-select']
                                                ) ?>
                                            </td>
                                            <td>
                                                <?= Html::textInput(
                                                    "{$field}_remarks",
                                                    $remark,
                                                    ['class' => 'form-control']
                                                ) ?>
                                            </td>
                                        </tr>
                                    <?php $index++;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>


                        <!-- Section D -->
                        <div class="tab-pane fade" id="sectionD">
                            <h4 class="mb-4">D. Experience Requirements</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Experience Requirements</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $experienceRows = [
                                        ['laeCat', 'Category LAE<br>(a) At least 90 days of technical management of section under their control in the 6 months period.', '66.A.30 6 (ii)'],
                                        ['catAB1Support', 'Category A, B1.2 and B1.4; Support Staff:<br>(a) 3 years practical maintenance experience on operating aircraft (non-technical training).<br>(b) 2 years practical maintenance experience on operating aircraft (skill worker).<br>(c) 1 year practical maintenance experience on operating aircraft (Basic Training Course).', '66.A.30 (a) 1'],
                                        ['catB2Support', 'Category B2, B1.1 and B1.3; Support Staff:<br>(a) 5 years practical maintenance experience on operating aircraft (non-technical training).<br>(b) 3 years practical maintenance experience on operating aircraft (skill worker).<br>(c) 2 years practical maintenance experience on operating aircraft (basic training).', '66.A.30 (a) 2'],
                                        ['acadRoute', 'Category B Via Academy Route:<br><strong>a) Degree:</strong><br>i) 2 Years working exp in Aircraft Maintenance Environment<br>ii) 1 Year Practical Maintenance Exp operating state aircraft (Type Training)<br><strong>b) Degree:</strong><br>i) 1 Year Practical Maintenance Exp operating state aircraft (Bridging Basic Training Course & Type Training)<br><strong>c) Diploma:</strong><br>i) 2 Years exp exercising Cat A privileges<br>ii) 1 Year Practical Maintenance Exp operating state aircraft (Cat A & Type Training Course)<br><strong>d) Diploma:</strong><br>i) 1 Year Practical Maintenance Exp operating state aircraft (Bridging Basic Training Course & Type Training)', '66.A.30 (a) 3'],
                                        ['catCStaff', 'Category C; Supervisor/Inspector/Certifying Staff:<br>(a) 3 years experience exercising Category B1.1, B1.3 or B2 privileges and/or support staff.<br>(b) 5 years experience exercising Category B1.2 or B1.4 privileges and/or support staff.', '66.A.30 (a) 4'],
                                        ['catCAcademic', 'Category C; Supervisor/Inspector/Certifying Staff through the academic route:<br>- 2 years experience exercising CAT B privileges.', '66.A.30 (a) 4'],
                                        ['soeLogbook', 'SOE / logbook to demonstrate practical maintenance.', 'AMC 66.A.45 (e)'],
                                    ];

                                    $index = 1;
                                    foreach ($experienceRows as [$field, $desc, $ref]) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>{$index}.</td>";
                                        echo "<td>{$desc}</td>";
                                        echo "<td class='text-center'>{$ref}</td>";
                                        echo "<td>" . Html::dropDownList("{$field}_status", null, [
                                            '' => 'Select',
                                            'Y' => 'Y',
                                            'N' => 'N',
                                            'NA' => 'N/A'
                                        ], ['class' => 'form-select']) . "</td>";
                                        echo "<td>" . Html::textInput("{$field}_remarks", '', ['class' => 'form-control']) . "</td>";
                                        echo "</tr>";
                                        $index++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Section E -->
                        <div class="tab-pane fade" id="sectionE">
                            <h4 class="mb-4">E. Aircraft Type/Task Training</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Aircraft Type/Task Training</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $typeTrainingRows = [
                                        ['typeB1B2', 'Aircraft type rating training for Category B1 and Category B2.', '66.A.45 (a) 2'],
                                        ['typeC', 'Aircraft type rating training for Category C.', '66.A.45 (a) 1'],
                                        ['typeLAE', 'Aircraft type rating training for Category LAE.', '66.A.45 (a) 1'],
                                        ['typeRefresher', 'Type Training refresher.', ''],
                                        ['typeWithin3Years', 'Type training completed within 3 years for Category B1 or B2.', 'Appendix III, MSTAR 66, 1.(a)(3)'],
                                        ['typeExamAssessment', 'Demonstrated by an examination and assessment.', 'Appendix III, MSTAR 66, 4'],
                                        ['comboB1B2LAE', 'Combination Category B1 and B2 theoretical for Category LAE (first type training).', ''],
                                        ['typeAcademicC', 'Category B1 or B2 theoretical and practical type training for academic route seeking Category C (first type training).', ''],
                                        ['ojtFirstType', 'On Job Training (first type training).', '66.A.45 (c)'],
                                        ['amtoAto', 'Conducted by an AMTO / ATO appropriately approved.', 'Appendix III, MSTAR 66, 1.(a)(1)'],
                                        ['vcInstruction', 'Distance learning and virtual classrooms (VC) instruction;<br>- Should have recognized from Competent Authority.<br>- Shall appeal approval to DGTA.', 'Appendix VII to AMC 147. A.145(i)'],
                                    ];

                                    $index = 1;
                                    foreach ($typeTrainingRows as [$field, $desc, $ref]) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>{$index}.</td>";
                                        echo "<td>{$desc}</td>";
                                        echo "<td class='text-center'>{$ref}</td>";
                                        echo "<td>" . Html::dropDownList("{$field}_status", null, [
                                            '' => 'Select',
                                            'Y' => 'Y',
                                            'N' => 'N',
                                            'NA' => 'N/A'
                                        ], ['class' => 'form-select']) . "</td>";
                                        echo "<td>" . Html::textInput("{$field}_remarks", '', ['class' => 'form-control']) . "</td>";
                                        echo "</tr>";
                                        $index++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Section F -->
                        <div class="tab-pane fade" id="sectionF">
                            <h4 class="mb-4">F. Conversion Provisions</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Conversion Provisions</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $conversionRows = [
                                        ['validLicense', 'Valid aircraft maintenance licence issued by Licensing Authority.', '66.A.70 (d)'],
                                        ['foreignRating', 'Foreign/civil aircraft maintenance licence rating(s).', '66.A.70 (d)'],
                                        ['foreignLimitation', 'Foreign/civil aircraft maintenance licence limitation.', '66.A.70 (c)'],
                                        ['passM10', 'Pass MSTAR-66 Module M10.', '66.A.70 (e)'],
                                    ];

                                    $index = 1;
                                    foreach ($conversionRows as [$field, $desc, $ref]) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>{$index}.</td>";
                                        echo "<td>{$desc}</td>";
                                        echo "<td class='text-center'>{$ref}</td>";
                                        echo "<td>" . Html::dropDownList("{$field}_status", null, [
                                            '' => 'Select',
                                            'Y' => 'Y',
                                            'N' => 'N',
                                            'NA' => 'N/A'
                                        ], ['class' => 'form-select']) . "</td>";
                                        echo "<td>" . Html::textInput("{$field}_remarks", '', ['class' => 'form-control']) . "</td>";
                                        echo "</tr>";
                                        $index++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Section G -->
                        <div class="tab-pane fade" id="sectionG">
                            <h4 class="mb-4">G. Removed Limitation</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Removed Limitation</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $removedLimitRows = [
                                        ['additionalModules', 'Passed applicable additional modules examination standard', ''],
                                        ['trainingCert', 'Theoretical and practical training certificate related to aircraft type.', '66.A.50 (c)'],
                                        ['practicalExp', 'Appropriate practical experience related to the aircraft type.', '66.A.50 9(b)'],
                                    ];

                                    $index = 1;
                                    foreach ($removedLimitRows as [$field, $desc, $ref]) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>{$index}.</td>";
                                        echo "<td>{$desc}</td>";
                                        echo "<td class='text-center'>{$ref}</td>";
                                        echo "<td>" . Html::dropDownList("{$field}_status", null, [
                                            '' => 'Select',
                                            'Y' => 'Y',
                                            'N' => 'N',
                                            'NA' => 'N/A'
                                        ], ['class' => 'form-select']) . "</td>";
                                        echo "<td>" . Html::textInput("{$field}_remarks", '', ['class' => 'form-control']) . "</td>";
                                        echo "</tr>";
                                        $index++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>


                        <!-- Section H -->
                        <div class="tab-pane fade" id="sectionH">
                            <h4 class="mb-4">H. Continuity of the Aircraft Maintenance Licence</h4>
                            <p class="text-muted mb-3">
                                Check the type of application form submitted. Indicate whether it complies (Y), does not comply (N), or is not applicable (N/A). Provide remarks if necessary.
                            </p>

                            <table class="table table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No.</th>
                                        <th style="width: 40%;">Continuity of the Aircraft Maintenance Licence</th>
                                        <th style="width: 10%;">TR/AMC/GM</th>
                                        <th style="width: 10%;">Comply/NC (Y/N/NA)</th>
                                        <th style="width: 35%;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $continuityRows = [
                                        ['sixMonthExp', 'At least 6 months maintenance experience in 2 years period.', '66.A.20 (b)'],
                                        ['refresherTraining', 'Refresher training (less than 6 months maintenance experience)', ''],
                                        ['renewalWindow', 'Renewal at least 1 month or not more than 3 months before due.', ''],
                                    ];

                                    $index = 1;
                                    foreach ($continuityRows as [$field, $desc, $ref]) {
                                        echo "<tr>";
                                        echo "<td class='text-center'>{$index}.</td>";
                                        echo "<td>{$desc}</td>";
                                        echo "<td class='text-center'>{$ref}</td>";
                                        echo "<td>" . Html::dropDownList("{$field}_status", null, [
                                            '' => 'Select',
                                            'Y' => 'Y',
                                            'N' => 'N',
                                            'NA' => 'N/A'
                                        ], ['class' => 'form-select']) . "</td>";
                                        echo "<td>" . Html::textInput("{$field}_remarks", '', ['class' => 'form-control']) . "</td>";
                                        echo "</tr>";
                                        $index++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php

                // helper to randomly check a box (50% chance)
                function isChecked()
                {
                    return (bool)random_int(0, 1);
                }

                // list of standard modules
                $modules = [
                    'M01' => 'Mathematics',
                    'M02' => 'Physics',
                    'M03' => 'Electrical Fundamentals',
                    'M04' => 'Electronic Fundamentals',
                    'M05' => 'Digital Techniques / Electronic Instrument Systems',
                    'M06' => 'Materials and Hardware',
                    'M07' => 'Maintenance Practices',
                    'M08' => 'Basic Aerodynamics',
                    'M09' => 'Human Factors',
                    'M10' => 'Aviation Legislation',
                ];

                // the five column keys
                $columns = [
                    'turbine_aero'  => 'Turbine',
                    'piston_aero'   => 'Piston',
                    'turbine_heli'  => 'Turbine',
                    'piston_heli'   => 'Piston',
                    'b2_avionics'   => 'B2',
                ];

                // manual extra rows
                $manualRows = [
                    ['M11A', 'Turbine Aeroplane Aerodynamics, Structures and Systems', ['turbine_aero']],
                    ['M11B', 'Piston Aeroplane Aerodynamics, Structures and Systems', ['piston_aero']],
                    ['M12',  'Helicopter Aerodynamics, Structures and Systems',         ['turbine_heli', 'piston_heli']],
                    ['M13',  'Aircraft Aerodynamics, Structures and Systems',           ['b2_avionics']],
                    ['M14',  'Propulsion',                                             ['b2_avionics']],
                    ['M15',  'Gas Turbine Engine',                                     ['turbine_aero', 'turbine_heli']],
                    ['M16',  'Piston Engine',                                          ['piston_aero', 'piston_heli']],
                    ['M17',  'Propeller',                                              ['turbine_aero', 'piston_aero']],
                ];

                // military modules
                $militaryModules = [
                    'M50' => 'Essential Principles of Armament',
                    'M51' => 'Weapon Stores System',
                    'M52' => 'Operational Attack Systems',
                    'M53' => 'Surveillance and Electronic Warfare',
                    'M54' => 'Crew Safety',
                    'M55' => 'Military Communication Systems',
                ];
                ?>
                <!-- Table 1 -->
                <div class="tab-pane fade" id="table1-main" role="tabpanel">
                    <h4 class="mb-4">Table 1: Basic Examination Standard or Subject Course Taken Equivalent To Knowledge Standard</h4>

                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2">Module No.</th>
                                <th rowspan="2">Module Name</th>
                                <th colspan="2">A or B1 Aeroplane</th>
                                <th colspan="2">A or B1 Helicopter</th>
                                <th rowspan="2">B2 Avionics</th>
                            </tr>
                            <tr>
                                <th><?= Html::encode($columns['turbine_aero']) ?></th>
                                <th><?= Html::encode($columns['piston_aero']) ?></th>
                                <th><?= Html::encode($columns['turbine_heli']) ?></th>
                                <th><?= Html::encode($columns['piston_heli']) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $code => $name): ?>
                                <tr>
                                    <td><?= Html::encode($code) ?></td>
                                    <td class="text-start"><?= Html::encode($name) ?></td>
                                    <?php foreach (array_keys($columns) as $col): ?>
                                        <?php $checked = isChecked() ? 'checked' : '' ?>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <?= $checked ? '<span>x</span>' : '<span>&nbsp;</span>' ?>
                                                <input
                                                    type="checkbox"
                                                    name="<?= $code . '_' . $col ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $checked ?>>
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach ?>

                            <?php foreach ($manualRows as list($code, $desc, $validCols)): ?>
                                <tr>
                                    <td><?= Html::encode($code) ?></td>
                                    <td class="text-start"><?= $desc ?></td>
                                    <?php foreach (array_keys($columns) as $col): ?>
                                        <?php
                                        $checked = in_array($col, $validCols) && isChecked() ? 'checked' : '';
                                        ?>
                                        <td>
                                            <?php if (in_array($col, $validCols)): ?>
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <?= $checked ? '<span>x</span>' : '<span>&nbsp;</span>' ?>
                                                    <input
                                                        type="checkbox"
                                                        name="<?= $code . '_' . $col ?>"
                                                        class="form-check-input"
                                                        style="transform: scale(1.5);"
                                                        <?= $checked ?>>
                                                </div>
                                            <?php else: ?>
                                                &nbsp;
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach ?>

                            <?php foreach ($militaryModules as $code => $name): ?>
                                <tr>
                                    <td><?= Html::encode($code) ?></td>
                                    <td class="text-start"><?= Html::encode($name) ?></td>
                                    <?php foreach (array_keys($columns) as $col): ?>
                                        <?php
                                        // only M55 gets B2
                                        $valid = $code === 'M55' ? $col === 'b2_avionics' : true;
                                        $checked = $valid && isChecked() ? 'checked' : '';
                                        ?>
                                        <td>
                                            <?php if ($valid): ?>
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <?= $checked ? '<span>*</span>' : '<span>&nbsp;</span>' ?>
                                                    <input
                                                        type="checkbox"
                                                        name="<?= $code . '_' . $col ?>"
                                                        class="form-check-input"
                                                        style="transform: scale(1.5);"
                                                        <?= $checked ?>>
                                                </div>
                                            <?php else: ?>
                                                &nbsp;
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach ?>

                            <!-- Category apply row -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">Category apply :</td>
                                <?php foreach (array_keys($columns) as $col): ?>
                                    <?php $checked = isChecked() ? 'checked' : '' ?>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <input
                                                type="checkbox"
                                                name="category_apply_<?= $col ?>"
                                                class="form-check-input"
                                                style="transform: scale(1.5);"
                                                <?= $checked ?>>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Appropriate Modules/Subject -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">Appropriate Modules/Subject:</td>
                                <?php foreach (array_keys($columns) as $col): ?>
                                    <?php
                                    $yesChecked = isChecked() ? 'checked' : '';
                                    $noChecked  = !$yesChecked ? 'checked' : '';
                                    ?>
                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span>Yes</span>
                                                <input
                                                    type="checkbox"
                                                    name="appropriate_yes_<?= $col ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $yesChecked ?>>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>No</span>
                                                <input
                                                    type="checkbox"
                                                    name="appropriate_no_<?= $col ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $noChecked ?>>
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- With Limitation -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">With Limitation :</td>
                                <?php foreach (array_keys($columns) as $col): ?>
                                    <?php
                                    $yesChecked = isChecked() ? 'checked' : '';
                                    $noChecked  = !$yesChecked ? 'checked' : '';
                                    ?>
                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span>Yes</span>
                                                <input
                                                    type="checkbox"
                                                    name="limit_yes_<?= $col ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $yesChecked ?>>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>No</span>
                                                <input
                                                    type="checkbox"
                                                    name="limit_no_<?= $col ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $noChecked ?>>
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Evaluation Findings -->
                <?php

                /* Random seed data */

                $findingOptions = [
                    'a' => 'a. Full compliance without limitation',
                    'b' => 'b. Full compliance with limitation',
                    'c' => 'c. Postponed with enquiry',
                    'd' => 'd. Non-compliance and rejected',
                ];

                $categoryOptions = [
                    'a'    => 'CAT A',
                    'b1_1' => 'CAT B1.1',
                    'b1_2' => 'CAT B1.2',
                    'b1_3' => 'CAT B1.3',
                    'b1_4' => 'CAT B1.4',
                    'b2'   => 'CAT B2',
                    'c1'   => 'CAT C1',
                    'c2'   => 'CAT C2',
                    'lae'  => 'CAT LAE',
                ];

                $remarksPool = [
                    'All requirements met satisfactorily.',
                    'Minor discrepancies noted.',
                    'Further documentation required.',
                    'Non-compliance found in section B.',
                    'Complies with conditions.',
                ];

                $randomFinding    = array_rand($findingOptions);
                $randomCategory   = array_rand($categoryOptions);
                $randomLimit      = rand(1, 20);
                $randomPrivilege  = 'PRIV-' . rand(100, 999);
                $randomLicence    = 'LIC-' . strtoupper(substr(md5(mt_rand()), 0, 8));
                $randomDate       = date('Y-m-d', strtotime('-' . rand(0, 365) . ' days'));
                $randomRemark     = $remarksPool[array_rand($remarksPool)];
                ?>

                <!-- Evaluation Findings -->
                <div class="tab-pane fade" id="findings" role="tabpanel">
                    <h4 class="mb-4">Evaluation Findings</h4>

                    <div class="card">
                        <div class="card-body">
                            <!-- Findings radio options -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Finding :</label>
                                <div class="row">
                                    <?php foreach ($findingOptions as $value => $label): ?>
                                        <?php $checked = $value === $randomFinding ? 'checked' : ''; ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span><?= Html::encode($label) ?></span>
                                                <input
                                                    type="radio"
                                                    name="finding"
                                                    value="<?= $value ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $checked ?>>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Category SAML', 'category_saml', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::dropDownList(
                                    'category_saml',
                                    $randomCategory,
                                    $categoryOptions,
                                    ['prompt' => 'Select Category', 'class' => 'form-select']
                                ) ?>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Type Rating', 'type_rating', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::fileInput('type_rating', '', ['class' => 'form-control']) ?>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Limitation Number', 'limitation_number', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput(
                                    'limitation_number',
                                    $randomLimit,
                                    ['class' => 'form-control']
                                ) ?>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Privileges Transferred From', 'privileges_transferred', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput(
                                    'privileges_transferred',
                                    $randomPrivilege,
                                    ['class' => 'form-control']
                                ) ?>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Licence Number', 'licence_number', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput(
                                    'licence_number',
                                    $randomLicence,
                                    ['class' => 'form-control']
                                ) ?>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Initial Issue Date', 'initial_issue_date', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input(
                                    'date',
                                    'initial_issue_date',
                                    $randomDate,
                                    ['class' => 'form-control']
                                ) ?>
                            </div>

                            <!-- Remarks -->
                            <div class="mb-3">
                                <?= Html::label('Remarks', 'remarks', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textarea(
                                    'remarks',
                                    $randomRemark,
                                    ['class' => 'form-control', 'rows' => 3]
                                ) ?>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Evaluation Declarations -->
                <div class="tab-pane fade" id="declaration" role="tabpanel">
                    <h4 class="mb-4">Evaluation Declarations</h4>

                    <!-- Checked By Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white fw-bold">
                            a. Checked By
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>" style="width: 20%; height: auto;">
                                <p>Mej Mohd Azlan bin Hashimi</p>
                                <p>PS 2 CES</p>
                                <p>12 February 2025</p>
                            </div>
                        </div>
                    </div>

                    <!-- Verified By Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white fw-bold">
                            b. Verified By
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>" style="width: 20%; height: auto;">
                                <p>Lt Kol Lua Pei Ting</p>
                                <p>PS 1 ATTR </p>
                                <p>12 February 2025</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BoSTA-SAML Resolution -->
                <?php

                /* Random defaults */

                $bostaSeries       = 'BS' . rand(1000, 9999);
                $bostaDate         = date('Y-m-d', strtotime('-' . rand(0, 365) . ' days'));
                $boardOptions      = ['approved', 'not_approved', 'postponed'];
                $randomBoard       = $boardOptions[array_rand($boardOptions)];
                $licenceNumberRes  = 'LIC-' . strtoupper(substr(md5(mt_rand()), 0, 8));
                $initialIssueRes   = date('Y-m-d', strtotime('-' . rand(0, 365) . ' days'));

                $samlOptions       = [
                    'a' => 'Basic Licence',
                    'b' => 'Basic Licence with Type Rating',
                    'c' => 'Inclusion of Another Category',
                    'd' => 'Inclusion of Type Rating',
                    'e' => 'Removal of Limitation (Basic Licence)',
                    'f' => 'Removal of Limitation (Type Rating)',
                    'g' => 'Foreign / Civil Licence Conversion.',
                ];
                $chosenInitial     = array_rand($samlOptions, rand(1, 3));
                if (!is_array($chosenInitial)) {
                    $chosenInitial = [$chosenInitial];
                }
                $foreignRefNo      = 'REF-' . rand(100, 999);
                $aircraftGroup     = 'Type ' . chr(rand(65, 90));
                $categoryOptions   = ['lae', 'c_certifying', 'A1', 'A2', 'A3', 'A4', 'B1.1', 'B1.2', 'B1.3', 'B1.4', 'b2_avionics'];
                $randomCategoryRes = $categoryOptions[array_rand($categoryOptions)];
                ?>

                <!-- BoSTA-SAML Resolution -->
                <div class="tab-pane fade" id="resolution" role="tabpanel">
                    <h4 class="mb-4">BoSTA-SAML Resolution</h4>

                    <div class="card">
                        <div class="card-body">

                            <!-- BoSTA-SAML Series No -->
                            <div class="mb-3">
                                <?= Html::label('BoSTA-SAML Series No', 'bosta_series', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('bosta_series', $bostaSeries, ['class' => 'form-control']) ?>
                            </div>

                            <!-- Date -->
                            <div class="mb-3">
                                <?= Html::label('Date', 'bosta_date', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input('date', 'bosta_date', $bostaDate, ['class' => 'form-control']) ?>
                            </div>

                            <!-- Board Resolution -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Board Resolution:</label>
                                <div class="row">
                                    <?php foreach ($boardOptions as $value): ?>
                                        <div class="col-md-4 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php
                                                $labels = [
                                                    'approved'     => 'a. Approved',
                                                    'not_approved' => 'b. Not Approved',
                                                    'postponed'    => 'c. Postponed'
                                                ];
                                                ?>
                                                <span><?= Html::encode($labels[$value]) ?></span>
                                                <input
                                                    type="radio"
                                                    name="board_resolution"
                                                    value="<?= $value ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= $randomBoard === $value ? 'checked' : '' ?>>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Licence Number -->
                            <div class="mb-3">
                                <?= Html::label('Licence Number', 'licence_number_res', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('licence_number_res', $licenceNumberRes, ['class' => 'form-control']) ?>
                            </div>

                            <!-- Initial Issue Date -->
                            <div class="mb-3">
                                <?= Html::label('Initial Issue Date', 'initial_issue_date_res', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input('date', 'initial_issue_date_res', $initialIssueRes, ['class' => 'form-control']) ?>
                            </div>

                            <!-- SAML Initial Issue -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">SAML Initial Issue:</label>
                                <div class="row">
                                    <?php foreach ($samlOptions as $key => $label): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span><?= $key ?>. <?= Html::encode($label) ?></span>
                                                <input
                                                    type="checkbox"
                                                    name="saml_initial_issue[]"
                                                    value="<?= $key ?>"
                                                    class="form-check-input"
                                                    style="transform: scale(1.5);"
                                                    <?= in_array($key, $chosenInitial) ? 'checked' : '' ?>>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <!-- Ref No. for Foreign Conversion -->
                                    <div class="mb-4">
                                        <?= Html::label('Ref No (if Foreign Conversion)', 'foreign_ref_no', ['class' => 'form-label']) ?>
                                        <?= Html::textInput('foreign_ref_no', $foreignRefNo, ['class' => 'form-control']) ?>
                                    </div>
                                </div>

                                <!-- Aircraft Type/Group -->
                                <div class="mb-4">
                                    <?= Html::label('Aircraft Type/Group', 'aircraft_type_group', ['class' => 'form-label fw-bold']) ?>
                                    <?= Html::textarea('aircraft_type_group', $aircraftGroup, ['class' => 'form-control', 'rows' => 3]) ?>
                                </div>

                                <!-- Category SAML -->
                                <div class="mb-4">
                                    <?= Html::label('Category SAML', null, ['class' => 'form-label fw-bold']) ?>

                                    <!-- a. Category LAE -->
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <span>a. Category LAE</span>
                                        <input
                                            type="radio"
                                            name="category_saml"
                                            value="lae"
                                            class="form-check-input"
                                            style="transform: scale(1.5);"
                                            <?= $randomCategoryRes === 'lae' ? 'checked' : '' ?>>
                                    </div>

                                    <!-- b. Category C -->
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <span>b. Category C - Supervisor/Inspector/Certifying Staff</span>
                                        <input
                                            type="radio"
                                            name="category_saml"
                                            value="c_certifying"
                                            class="form-check-input"
                                            style="transform: scale(1.5);"
                                            <?= $randomCategoryRes === 'c_certifying' ? 'checked' : '' ?>>
                                    </div>

                                    <!-- c. Category A with sub-options -->
                                    <div class="mb-2">
                                        <div>c. Category A - Aircraft Maintenance Mechanic</div>
                                        <div class="ms-4">
                                            <?php foreach (['A1' => 'Turbine Aeroplane', 'A2' => 'Piston Aeroplane', 'A3' => 'Turbine Helicopter', 'A4' => 'Piston Helicopter'] as $code => $lbl): ?>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span><?= Html::encode($lbl) ?></span>
                                                    <input
                                                        type="radio"
                                                        name="category_saml"
                                                        value="<?= $code ?>"
                                                        class="form-check-input"
                                                        style="transform: scale(1.5);"
                                                        <?= $randomCategoryRes === $code ? 'checked' : '' ?>>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- d. Category B1 with sub-options -->
                                    <div class="mb-2">
                                        <div>d. Category B1 - Aeromechanical Support Staff</div>
                                        <div class="ms-4">
                                            <?php foreach (['B1.1' => 'Turbine Aeroplane', 'B1.2' => 'Piston Aeroplane', 'B1.3' => 'Turbine Helicopter', 'B1.4' => 'Piston Helicopter'] as $code => $lbl): ?>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span><?= Html::encode($lbl) ?></span>
                                                    <input
                                                        type="radio"
                                                        name="category_saml"
                                                        value="<?= $code ?>"
                                                        class="form-check-input"
                                                        style="transform: scale(1.5);"
                                                        <?= $randomCategoryRes === $code ? 'checked' : '' ?>>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- e. Category B2 -->
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <span>e. Category B2 - Avionic Support Staff</span>
                                        <input
                                            type="radio"
                                            name="category_saml"
                                            value="b2_avionics"
                                            class="form-check-input"
                                            style="transform: scale(1.5);"
                                            <?= $randomCategoryRes === 'b2_avionics' ? 'checked' : '' ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <?php

                /* limitation descriptions */
                $limitations = [
                    1  => 'Excluding electrical power generation & distribution systems.',
                    2  => 'Excluding instrument systems, INS/IRS and Flight Directors systems.',
                    3  => 'Excluding autopilot systems on aeroplanes',
                    4  => 'Excluding autopilot systems on helicopter',
                    5  => 'Excluding automatic landing and auto throttle systems on aeroplanes.',
                    6  => 'Excluding radio communication/navigation and radar systems.',
                    7  => 'Excluding radio radar systems.',
                    8  => 'Excluding armament, weapon system and crew safety',
                    9  => 'Excluding avionic LRUs.',
                    10 => 'Excluding airframe.',
                    11 => 'Excluding engine.',
                    12 => 'Excluding all pressurised aeroplanes.',
                    13 => 'Excluding navigational and electronic instrument systems, FDR, GPWS and vibration monitoring systems.',
                    14 => 'Excluding all tasks with the exception of Compass Compensation and adjustment only.',
                    15 => 'Excluding propellers',
                    16 => 'Excluding maintenance tasks on wooden structures and fabric covering.',
                    17 => 'Excluding operational attack system, surveillance and electronic warfare, and military communication',
                    18 => 'Excluding certification privileges',
                    19 => 'Excluding supervisor privileges - airframe',
                    20 => 'Excluding supervisor privileges - engine',
                    21 => 'Excluding supervisor privileges - electrical',
                    22 => 'Excluding supervisor privileges - instrument',
                    23 => 'Excluding engineering design privileges',
                ];

                /* pool for random remarks */
                $remarksOptions = [
                    'Limited to basic tasks only.',
                    'Requires additional training.',
                    'Complies with current certification.',
                    'Not applicable for this module.',
                    'Further review needed.',
                ];

                /* possible module codes for remarks section */
                $moduleOptions = ['M01', 'M02', 'M03', 'M04', 'M05', 'M06', 'M07', 'M08', 'M09', 'M10'];

                /* pick random values for the remarks table */
                $randomRemark        = $remarksOptions[array_rand($remarksOptions)];
                $randomLimitationNo  = rand(1, count($limitations));
                $randomModule        = $moduleOptions[array_rand($moduleOptions)];
                ?>

                <!-- Limitation List -->
                <div class="tab-pane fade" id="limitation" role="tabpanel">
                    <h4 class="mb-4">Limitation List</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th style="width: 10%;">Limitation No.</th>
                                    <th>Limitation Descriptions</th>
                                    <th style="width: 10%;">Select</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($limitations as $no => $desc):
                                    $checked = isChecked() ? 'checked' : '';
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no ?></td>
                                        <td><?= Html::encode($desc) ?></td>
                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                name="limitations[]"
                                                value="<?= $no ?>"
                                                class="form-check-input"
                                                style="transform: scale(1.4);"
                                                <?= $checked ?>>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Remarks Section -->
                    <div class="mt-4">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th style="width: 35%;">Remarks</th>
                                    <th style="width: 20%;">Limitation No</th>
                                    <th>Module</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <?= Html::textarea(
                                            'limitation_remarks',
                                            $randomRemark,
                                            ['class' => 'form-control', 'rows' => 3]
                                        ) ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?= Html::textInput(
                                            'limitation_no',
                                            $randomLimitationNo,
                                            ['class' => 'form-control']
                                        ) ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?= Html::textInput(
                                            'limitation_module',
                                            $randomModule,
                                            ['class' => 'form-control']
                                        ) ?>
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