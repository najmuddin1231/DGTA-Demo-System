<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="card">
    <div class="card-header bg-primary">
        <div class="d-flex justify-content-between align-items-center">
            <div>MSTAR 147 Approval Recommendation Report (Form 22)</div>
            <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/mstar147.pdf') ?>', '_blank')">
                <span class="me-2">Print All</span> <i class="fa fa-print"></i>
            </button>
        </div>
    </div>
    <ds class="card-body">

        <?php if ($part == 1): ?>
        <div class="btn-group  my-3" role="group" aria-label="Basic example">
            <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn button-light-secondary">Part 1</a>
            <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
            <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
            <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
            <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
            <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
        </div>
 
        <!--View Card-->
        <div class="card" id="viewCard">
            <div class="card-header bg-secondary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>Part 1-General</div>
                    <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-1.pdf') ?>', '_blank')">
                        <span class="me-2">Print</span> <i class="fa fa-print"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-5">
                <div class="row my-4">
                    <div class="col-4">Name Of Organisation</div>
                    <div class="col-8">:  Gading Kasturi Sdn Bhd</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Approval Reference</div>
                    <div class="col-8">
                       : -
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Requested approval rating/Form 11 dated</div>
                    <div class="col-8">
                        : -
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Other approvals held (if app)</div>
                    <div class="col-8">
                        : - 
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Address of facility audited</div>
                    <div class="col-8">: Sel Latihan Teknikal,Cawangan Latihan Aviasi, Rejimen 881 PUTD, Kem Mahkota, 86000, KLUANG, Johor</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Audit Serial No</div>
                    <div class="col-8">: Siri 84/44</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date(s) of audit(s)</div>
                    <div class="col-8">
                    : 40/08/4044 - 44/08/4044
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Audit reference(s)</div>
                    <div class="col-8">:</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Persons interviewed</div>
                    <div class="col-8">
                        : Mej Mohd Aizat HAzwan bin Nor Azman<br>
                        SSJn Ahmad Tarmizi bin Abdul Rasyid<br>
                        Sjn Mohammad Arif bin Azman<br>
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date of MSTAR Form 22 Part 1 completion</div>
                    <div class="col-8">
                        : 22/08/2024
                    </div>
                </div>
                
                <div class="row my-4">
                    <div class="col-4">DGTA Auditor</div>
                    <div class="col-8">
                        <table class="table table-bordered text-center my-2">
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
                        <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Cdr Mohd Faizal bin Halim RMN</p>
                                    <p>PS 2</p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Maj Mohd Azlan bin Hashimi RMAF</p>
                                    <p>PS 2</p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Mej Wan Nurdiana binti Wan Yusoff RMAF</p>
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
        <?php elseif($part == 2): ?>
            <div class="btn-group  my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn button-light-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
            </div>

            <!--View Card-->
            <div class="card" id="viewCard" >
                <div class="card-header bg-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PART  2 : MSTAR 147 COMPLIANCE/SURVEILLANCE AUDIT REVIEW</div>
                        <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-2.pdf') ?>', '_blank')">
                            <span class="me-2">Print</span> <i class="fa fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="my-5">
                        <div class="mb-3">
                            <table class="table table-border bordered checkbox-td-width">
                                <thead class="bg-light">
                                    <tr>
                                        <td>Para</td>
                                        <td>Subject</td>
                                        <td>Amount of Sub Para</td>
                                        <td>Sub Para</td>
                                    </tr>   
                                </thead>
                                <tbody id="subParaBody">
                                    <tr>
                                        <td>147.A.105</td>
                                        <td>Personnel Requirements</td>
                                        <td>2</td>
                                        <td>l,c</td>
                                    </tr>
                                    <tr>
                                        <td>147.A.145</td>
                                        <td>Privileges of the Maintenance Training Organisation </td>
                                        <td>1</td>
                                        <td>g</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-3 mt-5 row">
                            <label class="col-3">Date</label>
                            <div class="col-9">: 22/08/2024</div>
                        </div>

                    <div class="row my-4">
                    <div class="col-4">DGTA Auditor</div>
                    <div class="col-8">
                        <table class="table table-bordered text-center my-2">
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
                        <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Cdr Mohd Faizal bin Halim RMN</p>
                                    <p>PS 2</p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Maj Mohd Azlan bin Hashimi RMAF</p>
                                    <p>PS 2</p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Mej Wan Nurdiana binti Wan Yusoff RMAF</p>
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
            <?php elseif($part == 3): ?>
            <div class="btn-group  my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn button-light-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
            </div>
            <!--View Card-->
            <div class="card" id="viewCard">
                <div class="card-header bg-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PART 3: COMPLIANCE WITH MSTAR 147 MAINTENANCE TRAINING ORGANISATION EXPOSITION (MTOE)</div>
                        <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-2.pdf') ?>', '_blank')">
                            <span class="me-2">Print</span> <i class="fa fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="d-flex justify-content-center text-align-center my-5">
                        <h5><b>PART 1 - GENERAL</b></h5>
                    </div>

                    <div class="mb-5">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Title</th>
                                    <th>Satisfactions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>    
                                <td>1.1</td>
                                <td>Background of Organisation</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox1" type="checkbox" checked>
                                        <label for="checkbox1"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.2</td>
                                <td>Purpose of MTOE</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox2" type="checkbox" checked>
                                        <label for="checkbox2"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.3</td>
                                <td>Management of this MTOE</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox3" type="checkbox" checked>
                                        <label for="checkbox3"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.4</td>
                                <td>Condition of Use</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox4" type="checkbox" checked>
                                        <label for="checkbox4"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.5</td>
                                <td>List of Abbreviations Used</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox5" type="checkbox" checked>
                                        <label for="checkbox5"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.6</td>
                                <td>Definitions</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox6" type="checkbox" checked>
                                        <label for="checkbox6"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.7</td>
                                <td>Scope and Level of Approved Training</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary" >
                                        <input id="checkbox7" type="checkbox" checked>
                                        <label for="checkbox7"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.8</td>
                                <td>Training Description</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox8" type="checkbox" checked>
                                        <label for="checkbox8"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.9</td>
                                <td>Award and Retention of AMTO Certification</td>  
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox9" type="checkbox" checked>
                                        <label for="checkbox9"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.10</td>
                                <td>Changes to AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox10" type="checkbox" checked>
                                        <label for="checkbox10"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.11</td>
                                <td>Duration of AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox11" type="checkbox" checked>
                                        <label for="checkbox11"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.12</td>
                                <td>Termination of AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox12" type="checkbox" checked>
                                        <label for="checkbox12"></label>
                                    </div>
                                </td>
                            </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="col-12 text-center mb-4">
                        <h2 class="text-danger">-- Will be display the same as in the exact in the report --</h2>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>MTOE Reference</label>
                        </div>
                        <div class="col-9">
                            : 881PUTD/CWGAVIASA.500-5/9/513/MTOE
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>MTOE Amendment</label>
                        </div>
                        <div class="col-9">
                            : 1st edition, Revision 0
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>Date of MSTAR Form 22 Part 3 completion</label>
                        </div>
                        <div class="col-9">
                            :  20/06/2024
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>DGTA Auditor Signature</label>
                        </div>
                        <div class="col-9">
                            <table class="table table-bordered text-center my-2">
                                <thead class="bg-light">
                                <tr>
                                    <th scope="col"><b>Name & Signature</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>
                                    <img src="<?= Url::to('@web/images/naj_sign.jpg') ?>"  style="width: 20%; height: auto;">
                                    <p>Lt Cdr Mohd Faizal bin Halim RMN</p>
                                    <p>PS 2 ATTR </p>
                                    <p>12 February 2025</p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <?php elseif($part == 4): ?>
            <div class="btn-group  my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn button-light-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
            </div>
            <!--Edit Card-->
            <div class="card" id="editCard">
                <div class="card-header bg-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PART 4: FINDINGS REGARDING MSTAR 147 COMPLIANCE STATUS</div>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="mt-3">
                        <div class="mb-3">
                            <table class="table table-border bordered checkbox-td-width">
                                <thead class="bg-light">
                                    <tr>
                                        <td>Findings</td>
                                        <td>Part 2 or 3 ref.</td>
                                        <td>Audit Reference(s) Findings</td>
                                        <td>Car Form</td>
                                        <td>Date Due</td>
                                        <td>Status</td>
                                    </tr>   
                                </thead>
                                <tbody id="subParaBody">
                                    <tr>
                                        <td>1</td>
                                        <td>147.A.145(g) & AMC</td>
                                        <td>Approved Curriculum</td>
                                        <td>
                                            <div class="col-12">
                                                <a href="/dgta-system-demo/web/uploads/dummy.pdf" class="btn btn-primary btn-sm" target="_blank">
                                                    Open Finding
                                                </a>

                                                <a href="/dgta-system-demo/web/uploads/dummy.pdf" class="btn btn-secondary btn-sm" target="_blank">
                                                    Closed Finding
                                                </a>
                                            </div>
                                        </td>
                                        <td>21/10/2024</td>
                                        <td>
                                            <?= Html::a('CLOSE', ['amto-audit/part-4-details', 'status' => 'close'], ['class' => 'text-success']) ?>                                        
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>


            <?php elseif($part == 5): ?>
            <div class="btn-group  my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn button-light-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
            </div>
  
              <!--View Card-->
            <div class="card" id="viewCard" >
                <div class="card-header bg-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PART 5: MSTAR 147 APPROVAL OR CONTINUED APPROVAL OR CHANGE RECOMMENDATION</div>
                        <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-5-6.pdf') ?>', '_blank')">
                            <span class="me-2">Print</span> <i class="fa fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="row my-4">
                        <div class="col-4">Name Of Organisation</div>
                        <div class="col-8">:  Gading Kasturi Sdn Bhd</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval Reference</div>
                        <div class="col-8">
                            : -
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Audit reference(s)</div>
                        <div class="col-8">:  DGTA.2I3/8/10 dated 11 Jul 24</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            : - 
                        </div>
                    </div>

                    <div>
                    <div class="radio radio-primary">
                        <input id="radioinline1" type="radio" name="radio1" value="option1" checked>
                        <label for="radioinline1">Or, it is recommended that the MSTAR 147 scope of approval specified in MSTAR Form 11 referenced ... To be continued</label>
                    </div>


                    <div class="row my-4">
                        <div class="col-4">Name & Signature of recommending DGTA Lead Auditor   </div>
                        <div class="col-8">
                            :
                        </div>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-4">DGTA Control Office</div>
                        <div class="col-8">
                            :  TAQR - DGTA.213/8/l7 29 Aug 24
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of recommendation</div>
                        <div class="col-8">
                            : 14/11/2024
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">MSTAR Form 22 review (quality check)</div>
                        <div class="col-8">
                            :
                        </div>
                    
                </div>
                    
            </div>
            <?php elseif($part == 6): ?>
            <div class="btn-group  my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/view', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/view', 'part' => 6]) ?>" class="btn button-light-secondary">Part 6</a>
            </div>

            <!--View Card-->
            <div class="card" id="viewCard">
                <div class="card-header bg-secondary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>PART 6: MSTAR 147 BOARD OF STATE TECHNICAL AIRWORTHINESS</div>
                        <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-5-6.pdf') ?>', '_blank')">
                            <span class="me-2">Print</span> <i class="fa fa-print"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="row my-4">
                        <div class="col-4">Board Of State Technical Airworthiness Reference</div>
                        <div class="col-8">
                            : BoSTA - OA Siri 134/24
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval</div>
                        <div class="col-8">
                            <div class="form-group m-b-0 m-checkbox-inline">
                                <div class="radio radio-primary">
                                    <input id="radioinline1" type="radio" name="radio1" value="option1" checked>
                                    <label for="radioinline1">Provisional</label>
                                </div>
                                <div class="radio radio-secondary">
                                    <input id="radioinline2" type="radio" name="radio1" value="option1">
                                    <label for="radioinline2">Full Certification</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval Reference</div>
                        <div class="col-8">
                            : DGTA.213/8/17 dated 18 Nov 24 (MYS.GDTA.147.002)
                        </div>
                    </div>

                    <div class="text-start my-5">
                        <p>The following MSTAR 147 scope and level of approval or continued approval for this organisation :</p>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Scope of Training</div>
                        <div class="col-8">
                            :  1. Aeromechanical & Avionic (B1.3, B2, C & LAE)<br>
                            2. General Familiarisation Training (CL 1)
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Level of Training</div>
                        <div class="col-8">
                            :  Type/Task Training (A109 LOH Aircraft)
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Effective</div>
                        <div class="col-8">
                            :  15/11/2024
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Expiry</div>
                        <div class="col-8">
                            :  14/11/2025
                        </div>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-4">Remarks</div>
                        <div class="col-8">
                            : -
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    
document.getElementById("addSubPara").addEventListener("click", function () {
    var table = document.getElementById("subParaBody");

    var newRow = document.createElement("tr");
    newRow.innerHTML = `
        <td><input class="form-control input-primary" type="text" placeholder="Input text"></td>
        <td><input class="form-control input-primary" type="text" placeholder="Input text"></td>
        <td><input class="form-control input-primary" type="text" placeholder="Input text"></td>
        <td><input class="form-control input-primary" type="text" placeholder="Input text"></td>
        <td><input class="form-control input-primary" type="text" placeholder="Input text"></td>
        `;

    table.appendChild(newRow);

});

</script>
<script>
function addSign() {
        let container = document.getElementById('signContainer');
        let input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control mb-2';
        input.placeholder = 'Enter Staff ID';
        container.appendChild(input);
    }

    function removeSign() {

        let container = document.getElementById('signContainer');
        if (container.lastChild) {
            container.removeChild(container.lastChild);
        }
    }
</script>
