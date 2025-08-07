<?php

use yii\helpers\Html;
/* @var $this  yii\web\View */
/* @var $app   app\models\SamlApplications */
/* @var $check app\models\Checklist */
?>

<div class="saml-evaluation-checklist">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Evaluation On Application For A Grant Of Licensing</h1>
            <div class="d-flex gap-2">
                <a href="javascript:history.back()" class="btn btn-primary">Save</a>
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
                <li class="nav-item">
                    <a class="nav-link" id="closing-tab" data-bs-toggle="tab" href="#closing" role="tab">Closing</a>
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
                                    <!-- Row 1 -->
                                    <tr>
                                        <td class="text-center">1.</td>
                                        <td>Sponsor Letter from MSTAR-145 Quality Manager.</td>
                                        <td rowspan="2" class="text-center align-middle">66.A.15 (a) 6<br>66.A.15 (b) 6</td>
                                        <td><?= Html::dropDownList('sponsorLetter', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('sponsorLetter_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <!-- Row 2 -->
                                    <tr>
                                        <td class="text-center">2.</td>
                                        <td>
                                            A copy of NRIC/Passport.<br>
                                            <span class="ms-3">(a) At least 21 years of age.</span>
                                        </td>
                                        <td><?= Html::dropDownList('nricCopy', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('nricCopy_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <!-- Row 3 -->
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
                                        <td><?= Html::dropDownList('basicCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('basicCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">4.</td>
                                        <td>Basic Examination Standard Certification.</td>
                                        <td class="text-center">66.A.15 (b) 5</td>
                                        <td><?= Html::dropDownList('basicExamCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('basicExamCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">5.</td>
                                        <td>Conversion / extension / removal limitation / addition category or sub-categories Basic Training certification.</td>
                                        <td class="text-center">66.A.25<br>66.A.70<br>66.A.52<br>66.A.50</td>
                                        <td><?= Html::dropDownList('conversionBasicCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('conversionBasicCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">6.</td>
                                        <td>Conversion / Extension / removal limitation Modules Examination Standard Certification.</td>
                                        <td class="text-center">66.A.25<br>66.A.70<br>66.A.52<br>66.A.50</td>
                                        <td><?= Html::dropDownList('conversionExamCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('conversionExamCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">7.</td>
                                        <td>Schedule of experience record.</td>
                                        <td class="text-center">AMC 66.A.45 (e)</td>
                                        <td><?= Html::dropDownList('experienceSchedule', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('experienceSchedule_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">8.</td>
                                        <td>6 months practical experience for removal limitation.</td>
                                        <td class="text-center">66.A.50</td>
                                        <td><?= Html::dropDownList('practicalExp', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('practicalExp_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">9.</td>
                                        <td>
                                            Aircraft Type Training and Examination Certification:
                                            <ul class="mb-0 ps-3">
                                                <li>CL 1 General Familiarization</li>
                                                <li>CL 2 Service & Ground Handling</li>
                                                <li>CL 3 Line & Base Maintenance</li>
                                                <li>CL 4 Supervisor</li>
                                                <li>CL 5 Licence Aviation Engineer</li>
                                            </ul>
                                        </td>
                                        <td class="text-center">66.A.45</td>
                                        <td><?= Html::dropDownList('typeTrainingCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('typeTrainingCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">10.</td>
                                        <td>Refresher Certification.</td>
                                        <td class="text-center">TAAC-T-004</td>
                                        <td><?= Html::dropDownList('refresherCert', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('refresherCert_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">11.</td>
                                        <td>On Job Training Evidence (Logbook).</td>
                                        <td class="text-center">66.A.30<br>66.A.50</td>
                                        <td><?= Html::dropDownList('logbookEvidence', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('logbookEvidence_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">12.</td>
                                        <td>A copy of SAML for renewal / conversion / extension / suspension.</td>
                                        <td class="text-center">R 74 - c.<br>pg C7 - 3.b. (8)</td>
                                        <td><?= Html::dropDownList('samlCopy', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('samlCopy_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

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
                                        <td><?= Html::dropDownList('categoryLAE', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('categoryLAE_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">14.</td>
                                        <td>Coloured passport photograph (white background).</td>
                                        <td class="text-center">Form 19B</td>
                                        <td><?= Html::dropDownList('passportPhoto', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('passportPhoto_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">15.</td>
                                        <td>MSTAR-145 AMO authorisation certification / Approval Holder.</td>
                                        <td class="text-center">66.A.10</td>
                                        <td><?= Html::dropDownList('amoAuth', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('amoAuth_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">16.</td>
                                        <td>Confirmation letter from MSTAR-145 on maintenance experience.<br>Police Report (for replacement) if applicable.</td>
                                        <td class="text-center">66.A.10<br>Form 19B<br>Form 19E</td>
                                        <td><?= Html::dropDownList('confirmationLetter', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('confirmationLetter_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">17.</td>
                                        <td>Police Report (For replacement) if applicable</td>
                                        <td class="text-center">66.A.10<br>Form 19E</td>
                                        <td>
                                            <?= Html::dropDownList('policeReport_status', null, [
                                                '' => 'Select',
                                                'Y' => 'Y',
                                                'N' => 'N',
                                                'NA' => 'N/A'
                                            ], ['class' => 'form-select']) ?>
                                        </td>
                                        <td>
                                            <?= Html::textInput('policeReport_remarks', '', ['class' => 'form-control']) ?>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>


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
                                    <?php
                                    // 🔁 Rows 1–3
                                    $firstRows = [
                                        ['modExamStd', 'Appropriate subject modules basic examination standard.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                                        ['modCourseEquiv', 'Appropriate subject course taken equivalent to modules basic knowledge standard.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                                        ['militaryModules', 'Military specific System modules M50 to M55.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (h)'],
                                    ];
                                    $index = 1;
                                    foreach ($firstRows as [$field, $desc, $ref]) {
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

                                    <!-- ✍️ Row 4: First & Last Exam -->
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Basic examinations passed within 10 years.</td>
                                        <td class="text-center">66.A.25 (c)</td>
                                        <td><?= Html::dropDownList('examValidity_status', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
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

                                    <!-- ✍️ Row 5: Subjective exam paper -->
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Module M07, M09 and M10 subjective examination paper.</td>
                                        <td class="text-center">AMC 66.A.25 3</td>
                                        <td><?= Html::dropDownList('subjectiveM07M09M10_status', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
                                        <td><?= Html::textInput('subjectiveM07M09M10_remarks', '', ['class' => 'form-control']) ?></td>
                                    </tr>

                                    <!-- ✍️ Row 6: Exam Date / Due Date -->
                                    <tr>
                                        <td class="text-center"><?= $index++ ?>.</td>
                                        <td>Module M09 and M10 MCQ examination valid for 5 years.</td>
                                        <td class="text-center">AMC 66.A.25 4</td>
                                        <td><?= Html::dropDownList('mcqM09M10_status', null, ['' => 'Select', 'Y' => 'Y', 'N' => 'N', 'NA' => 'N/A'], ['class' => 'form-select']) ?></td>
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

                                    <?php
                                    // 🔁 Rows 7–9
                                    $finalRows = [
                                        ['partialCredit', 'Full or partial credit approval on basic knowledge examination.', '66.A.25 (d)'],
                                        ['bridgingLAE', 'Bridging Basic Training for Category LAE.', '66.A.25 (g)'],
                                        ['subcatModules', 'Subcategories additional modules examination.<br><strong>* Note: Fill Up Table 1</strong>', '66.A.25 (a)'],
                                    ];
                                    foreach ($finalRows as [$field, $desc, $ref]) {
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
                                <th>Turbine</th>
                                <th>Piston</th>
                                <th>Turbine</th>
                                <th>Piston</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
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

                            $columns = [
                                'turbine_aero',
                                'piston_aero',
                                'turbine_heli',
                                'piston_heli',
                                'b2_avionics'
                            ];

                            foreach ($modules as $code => $name) {
                                echo "<tr>";
                                echo "<td>{$code}</td>";
                                echo "<td class='text-start'>{$name}</td>";

                                // Loop through 5 column types
                                foreach ($columns as $col) {
                                    // Always show 'x' and checkbox
                                    echo "<td>
                                        <div class='d-flex align-items-center justify-content-center gap-2'>
                                            <span>x</span>
                                            <input type='checkbox' name='{$code}_{$col}' class='form-check-input' style='transform: scale(1.5);'>
                                        </div>
                                    </td>";
                                }

                                echo "</tr>";
                            }
                            // ✳️ Manually add M11A row
                            echo "<tr>";
                            echo "<td>M11A</td>";
                            echo "<td class='text-start'>Turbine Aeroplane Aerodynamics, Structures and Systems</td>";

                            // ✅ Only first column (Turbine Aeroplane) has x + checkbox
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 4; $i++) {
                                echo "<td></td>";
                            }
                            echo "</tr>";

                            // ✳️ Manually add M11B row
                            echo "<tr>";
                            echo "<td>M11B</td>";
                            echo "<td class='text-start'>Piston Aeroplane Aerodynamics, Structures and Systems </td>";

                            echo "<td></td>";

                            // ✅ Only Second column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 3; $i++) {
                                echo "<td></td>";
                            }
                            echo "</tr>";

                            // ✳️ Manually add M12 row
                            echo "<tr>";
                            echo "<td>M12</td>";
                            echo "<td class='text-start'>Helicopter Aerodynamics, Structures and Systems</td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 2; $i++) {
                                echo "<td></td>";
                            }

                            for ($i = 0; $i < 2; $i++) {
                                // ✅ Only Third & Forth column
                                echo "<td>
                                    <div class='d-flex align-items-center justify-content-center gap-2'>
                                        <span>x</span>
                                        <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                    </div>
                                </td>";
                            }

                            echo "<td></td>";
                            echo "</tr>";

                            // ✳️ Manually add M13 row
                            echo "<tr>";
                            echo "<td>M13</td>";
                            echo "<td class='text-start'>Aircraft Aerodynamics, Structures and Systems</td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 4; $i++) {
                                echo "<td></td>";
                            }

                            // ✅ Only Firth column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";
                            echo "</tr>";

                            // ✳️ Manually add M14 row
                            echo "<tr>";
                            echo "<td>M14</td>";
                            echo "<td class='text-start'>Propulsion</td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 4; $i++) {
                                echo "<td></td>";
                            }

                            // ✅ Only Firth column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";
                            echo "</tr>";

                            // ✳️ Manually add M15 row
                            echo "<tr>";
                            echo "<td>M15</td>";
                            echo "<td class='text-start'>Gas Turbine Engine</td>";

                            // ✅ Only First column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            echo "<td></td>";

                            // ✅ Only Third column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            // ❌ Leave other columns blank
                            for ($i = 0; $i < 2; $i++) {
                                echo "<td></td>";
                            }

                            echo "</tr>";

                            // ✳️ Manually add M16 row
                            echo "<tr>";
                            echo "<td>M16</td>";
                            echo "<td class='text-start'>Piston Engine</td>";

                            echo "<td></td>";

                            // ✅ Only Second column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            echo "<td></td>";

                            // ✅ Only Forth column
                            echo "<td>
                                <div class='d-flex align-items-center justify-content-center gap-2'>
                                    <span>x</span>
                                    <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                </div>
                            </td>";

                            echo "<td></td>";

                            echo "</tr>";

                            // ✳️ Manually add M16 row
                            echo "<tr>";
                            echo "<td>M16</td>";
                            echo "<td class='text-start'>Propeller</td>";

                            for ($i = 0; $i < 2; $i++) {
                                echo "<td>
                                    <div class='d-flex align-items-center justify-content-center gap-2'>
                                        <span>x</span>
                                        <input type='checkbox' name='M11A_turbine_aero' class='form-check-input' style='transform: scale(1.5);'>
                                    </div>
                                </td>";
                            }

                            echo "<td></td>";

                            echo "</tr>";

                            $militaryModules = [
                                'M50' => 'Essential Principles of Armament',
                                'M51' => 'Weapon Stores System',
                                'M52' => 'Operational Attack Systems',
                                'M53' => 'Surveillance and Electronic Warfare',
                                'M54' => 'Crew Safety',
                                'M55' => 'Military Communication Systems',
                            ];

                            $columns = [
                                'turbine_aero',
                                'piston_aero',
                                'turbine_heli',
                                'piston_heli',
                                'b2_avionics'
                            ];

                            foreach ($militaryModules as $code => $name) {
                                echo "<tr>";
                                echo "<td>{$code}</td>";
                                echo "<td class='text-start'>{$name}</td>";

                                foreach ($columns as $col) {
                                    // Only allow B2 for M55
                                    if ($code === 'M55' && $col !== 'b2_avionics') {
                                        echo "<td></td>";
                                        continue;
                                    }

                                    echo "<td>
                                        <div class='d-flex align-items-center justify-content-center gap-2'>
                                            <span>*</span>
                                            <input type='checkbox' name='{$code}_{$col}' class='form-check-input' style='transform: scale(1.5);'>
                                        </div>
                                    </td>";
                                }

                                echo "</tr>";
                            }
                            ?>
                            <!-- Category apply row -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">Category apply :</td>
                                <?php foreach (['turbine_aero', 'piston_aero', 'turbine_heli', 'piston_heli', 'b2_avionics'] as $col): ?>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <input type="checkbox" name="category_apply_<?= $col ?>" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- Appropriate Modules/Subject -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">Appropriate Modules/Subject:</td>
                                <?php foreach (['turbine_aero', 'piston_aero', 'turbine_heli', 'piston_heli', 'b2_avionics'] as $col): ?>
                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span>Yes</span>
                                                <input type="checkbox" name="appropriate_yes_<?= $col ?>" class="form-check-input" style="transform: scale(1.5);">
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>No</span>
                                                <input type="checkbox" name="appropriate_no_<?= $col ?>" class="form-check-input" style="transform: scale(1.5);">
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                            <!-- With Limitation -->
                            <tr>
                                <td colspan="2" class="fw-bold text-end">With Limitation :</td>
                                <?php foreach (['turbine_aero', 'piston_aero', 'turbine_heli', 'piston_heli', 'b2_avionics'] as $col): ?>
                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span>Yes</span>
                                                <input type="checkbox" name="limit_yes_<?= $col ?>" class="form-check-input" style="transform: scale(1.5);">
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>No</span>
                                                <input type="checkbox" name="limit_no_<?= $col ?>" class="form-check-input" style="transform: scale(1.5);">
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Evaluation Findings -->
                <div class="tab-pane fade" id="findings" role="tabpanel">
                    <h4 class="mb-4">Evaluation Findings</h4>

                    <div class="card">
                        <div class="card-body">
                            <!-- Findings radio options -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Finding :</label>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>a. Full compliance without limitation</span>
                                            <input type="radio" name="finding" value="a" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>b. Full compliance with limitation</span>
                                            <input type="radio" name="finding" value="b" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>c. Postponed with enquiry</span>
                                            <input type="radio" name="finding" value="c" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>d. Non-compliance and rejected</span>
                                            <input type="radio" name="finding" value="d" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <?= Html::label('Category SAML', 'category_saml', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::dropDownList('category_saml', null, [
                                    'a' => 'CAT A',
                                    'b1_1' => 'CAT B1.1',
                                    'b1_2' => 'CAT B1.2',
                                    'b1_3' => 'CAT B1.3',
                                    'b1_4' => 'CAT B1.4',
                                    'b2' => 'CAT B2',
                                    'c1' => 'CAT C1',
                                    'c2' => 'CAT C2',
                                    'lae' => 'CAT LAE',
                                ], ['prompt' => 'Select Category', 'class' => 'form-select']) ?>
                            </div>
                            <div class="mb-3">
                                <?= Html::label('Type Rating', 'type_rating', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::fileInput('type_rating', '', ['class' => 'form-control']) ?>
                            </div>
                            <div class="mb-3">
                                <?= Html::label('Limitation Number', 'limitation_number', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('limitation_number', '', ['class' => 'form-control']) ?>
                            </div>
                            <div class="mb-3">
                                <?= Html::label('Privileges Transferred From', 'privileges_transferred', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('privileges_transferred', '', ['class' => 'form-control']) ?>
                            </div>
                            <div class="mb-3">
                                <?= Html::label('Licence Number', 'licence_number', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('licence_number', '', ['class' => 'form-control']) ?>
                            </div>
                            <div class="mb-3">
                                <?= Html::label('Initial Issue Date', 'initial_issue_date', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input('date', 'initial_issue_date', '', ['class' => 'form-control']) ?>
                            </div>

                            <!-- Remarks -->
                            <div class="mb-3">
                                <?= Html::label('Remarks', 'remarks', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textarea('remarks', '', ['class' => 'form-control', 'rows' => 3]) ?>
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
                        <div class="card-body">
                            <div class="mb-3">
                                <?= Html::label('NRIC', 'checked_signature', ['class' => 'form-label']) ?>
                                <?= Html::textInput('checked_signature', '', ['class' => 'form-control']) ?>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <?= Html::submitButton('Submit & Request Verification', ['class' => 'btn btn-secondary']) ?>
                        </div>
                    </div>

                    <!-- Verified By Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white fw-bold">
                            b. Verified By
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <?= Html::label('NRIC', 'verified_signature', ['class' => 'form-label']) ?>
                                <?= Html::textInput('verified_signature', '', ['class' => 'form-control']) ?>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>

                <!-- BoSTA-SAML Resolution -->
                <div class="tab-pane fade" id="resolution" role="tabpanel">
                    <h4 class="mb-4">BoSTA-SAML Resolution</h4>

                    <div class="card">
                        <div class="card-body">

                            <!-- BoSTA-SAML Series No -->
                            <div class="mb-3">
                                <?= Html::label('BoSTA-SAML Series No', 'bosta_series', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('bosta_series', '', ['class' => 'form-control']) ?>
                            </div>

                            <!-- Date -->
                            <div class="mb-3">
                                <?= Html::label('Date', 'bosta_date', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input('date', 'bosta_date', '', ['class' => 'form-control']) ?>
                            </div>

                            <!-- Board Resolution -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Board Resolution:</label>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>a. Approved</span>
                                            <input type="radio" name="board_resolution" value="approved" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>b. Not Approved</span>
                                            <input type="radio" name="board_resolution" value="not_approved" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>c. Postponed</span>
                                            <input type="radio" name="board_resolution" value="postponed" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Licence Number -->
                            <div class="mb-3">
                                <?= Html::label('Licence Number', 'licence_number_res', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::textInput('licence_number_res', '', ['class' => 'form-control']) ?>
                            </div>

                            <!-- Initial Issue Date -->
                            <div class="mb-3">
                                <?= Html::label('Initial Issue Date', 'initial_issue_date_res', ['class' => 'form-label fw-bold']) ?>
                                <?= Html::input('date', 'initial_issue_date_res', '', ['class' => 'form-control']) ?>
                            </div>

                            <!-- SAML Initial Issue -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">SAML Initial Issue:</label>
                                <div class="row">
                                    <?php
                                    $samlOptions = [
                                        'a' => 'Basic Licence',
                                        'b' => 'Basic Licence with Type Rating',
                                        'c' => 'Inclusion of Another Category',
                                        'd' => 'Inclusion of Type Rating',
                                        'e' => 'Removal of Limitation (Basic Licence)',
                                        'f' => 'Removal of Limitation (Type Rating)',
                                        'g' => 'Foreign / Civil Licence Conversion.'
                                    ];
                                    foreach ($samlOptions as $key => $label): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span><?= $key ?>. <?= $label ?></span>
                                                <input type="checkbox" name="saml_initial_issue[]" value="<?= $key ?>" class="form-check-input" style="transform: scale(1.5);">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <!-- Ref No. for Foreign Conversion -->
                                    <div class="mb-4">
                                        <?= Html::label('Ref No (if Foreign Conversion)', 'foreign_ref_no', ['class' => 'form-label']) ?>
                                        <?= Html::textInput('foreign_ref_no', '', ['class' => 'form-control']) ?>
                                    </div>
                                </div>

                                <!-- Aircraft Type/Group -->
                                <div class="mb-4">
                                    <?= Html::label('Aircraft Type/Group', 'aircraft_type_group', ['class' => 'form-label fw-bold']) ?>
                                    <?= Html::textarea('aircraft_type_group', '', ['class' => 'form-control', 'rows' => 3]) ?>
                                </div>

                                <!-- Category SAML -->
                                <div class="mb-4">
                                    <?= Html::label('Category SAML', null, ['class' => 'form-label fw-bold']) ?>

                                    <!-- a. Category LAE -->
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>a. Category LAE</span>
                                            <input type="radio" name="category_saml" value="lae" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>

                                    <!-- b. Category C -->
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>b. Category C - Supervisor/Inspector/Certifying Staff</span>
                                            <input type="radio" name="category_saml" value="c_certifying" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>

                                    <!-- c. Category A with sub-options -->
                                    <div class="mb-2">
                                        <div>c. Category A - Aircraft Maintenance Mechanic</div>
                                        <div class="ms-4">
                                            <?php
                                            $catA = ['A1' => 'Turbine Aeroplane', 'A2' => 'Piston Aeroplane', 'A3' => 'Turbine Helicopter', 'A4' => 'Piston Helicopter'];
                                            foreach ($catA as $code => $label): ?>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span><?= $label ?></span>
                                                    <input type="radio" name="category_saml" value="<?= $code ?>" class="form-check-input" style="transform: scale(1.5);">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- d. Category B1 with sub-options -->
                                    <div class="mb-2">
                                        <div>d. Category B1 - Aeromechanical Support Staff</div>
                                        <div class="ms-4">
                                            <?php
                                            $catB1 = ['B1.1' => 'Turbine Aeroplane', 'B1.2' => 'Piston Aeroplane', 'B1.3' => 'Turbine Helicopter', 'B1.4' => 'Piston Helicopter'];
                                            foreach ($catB1 as $code => $label): ?>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span><?= $label ?></span>
                                                    <input type="radio" name="category_saml" value="<?= $code ?>" class="form-check-input" style="transform: scale(1.5);">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- e. Category B2 -->
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span>e. Category B2 - Avionic Support Staff</span>
                                            <input type="radio" name="category_saml" value="b2_avionics" class="form-check-input" style="transform: scale(1.5);">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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
                                <?php
                                $limitations = [
                                    1 => 'Excluding electrical power generation & distribution systems.',
                                    2 => 'Excluding instrument systems, INS/IRS and Flight Directors systems.',
                                    3 => 'Excluding autopilot systems on aeroplanes',
                                    4 => 'Excluding autopilot systems on helicopter',
                                    5 => 'Excluding automatic landing and auto throttle systems on aeroplanes.',
                                    6 => 'Excluding radio communication/navigation and radar systems.',
                                    7 => 'Excluding radio radar systems.',
                                    8 => 'Excluding armament, weapon system and crew safety',
                                    9 => 'Excluding avionic LRUs.',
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
                                    23 => 'Excluding engineering design privileges'
                                ];

                                foreach ($limitations as $no => $desc): ?>
                                    <tr>
                                        <td class="text-center"><?= $no ?></td>
                                        <td><?= $desc ?></td>
                                        <td class="text-center">
                                            <input type="checkbox" name="limitations[]" value="<?= $no ?>" class="form-check-input" style="transform: scale(1.4);">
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
                                        <?= Html::textarea('limitation_remarks', '', ['class' => 'form-control', 'rows' => 3]) ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?= Html::textInput('limitation_no', '', ['class' => 'form-control']) ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?= Html::textInput('limitation_module', '', ['class' => 'form-control']) ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Evaluation Declarations -->
                <div class="tab-pane fade" id="closing" role="tabpanel">
                    <h4 class="mb-4">Closing Checkist</h4>

                    <!-- Checked By Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white fw-bold">
                            Closing Session
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <?= Html::label('NRIC', 'checked_signature', ['class' => 'form-label']) ?>
                                <?= Html::textInput('checked_signature', '', ['class' => 'form-control']) ?>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <?= Html::a(
                                'Checklist Completed',
                                ['saml-applications/advance-checklist', 'id' => $app->id],
                                ['class' => 'btn btn-success']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>