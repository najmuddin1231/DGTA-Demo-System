<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="upload_finding.php" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="uploadModalLabel">Upload Finding</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="finding_type" id="findingTypeInput">
        <input type="hidden" name="finding_id" id="findingIdInput">
        <div class="mb-3">
          <label for="findingFile" class="form-label">Choose file</label>
          <input type="file" class="form-control" name="finding_file" id="findingFile" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Upload</button>
      </div>
    </form>
  </div>
</div>


<div class="card">
    <div class="card-header bg-primary">MSTAR 147 Approval Recommendation Report (Form 22)</div>
    <ds class="card-body">

        <?php if ($part == 1): ?>
        <div class="btn-group my-3" role="group" aria-label="Basic example">
            <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn button-light-secondary">Part 1</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
            <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
        </div>
        <!--Edit Card-->
        <div class="card" id="editCard" style="display:none;">
            <div class="card-header bg-secondary">Part 1-General</div>
            <div class="card-body">
                <div class="row my-4">
                    <div class="col-4">Name Of Organisation</div>
                    <div class="col-8">:  Sekolah Sistem Pesawat 4109 LOH Rej 881 PUTD</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Approval Reference</div>
                    <div class="col-8">
                        <input class="form-control" type="text">
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Requested approval rating/Form 11 dated</div>
                    <div class="col-8">
                        <input class="form-control" type="text">
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Other approvals held (if app)</div>
                    <div class="col-8">
                        <input class="form-control" type="text">
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Address of facility amto-audited</div>
                    <div class="col-8">:  Sel Latihan Teknikal,Cawangan Latihan Aviasi,  Rejimen 881  PUTD, Kem Mahkota, 86000, KLUANG, Johor</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">amto-audit Serial No</div>
                    <div class="col-8">:  Siri 84/44</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date(s) of amto-audit(s)</div>
                    <div class="col-8">:  40/08/4044 - 44/08/4044</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">amto-audit reference(s)</div>
                    <div class="col-8">:  DGTA.4I3/8/10 dated 11 Jul 44</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Persons interviewed</div>
                    <div class="col-8">
                        <textarea class="form-control"></textarea>
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date of MSTAR Form 22 Part 1 completion</div>
                    <div class="col-8">
                        <input class="form-control" type="text">
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Add Signature</div>
                    <div class="col-8">
                        <div id="signContainer">
                            <!-- Dynamic inputs will be added here -->
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary mt-2" onclick="addSign()"><i class="fa fa-plus"></i></button>
                            <button type="button" class="btn btn-secondary mt-2" onclick="removeSign()"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary">Confirm</button>
                </div>
            </div>
        </div>
        <!--View Card-->
        <div class="card" id="viewCard">
            <div class="card-body">
                <div class="d-flex justify-content-center mb-5">
                    <h3><b>PART 1 - GENERAL</b></h3>
                </div>
                <div class="row my-4">
                    <div class="col-4">Name Of Organisation</div>
                    <div class="col-8">:  Sekolah Sistem Pesawat 4109 LOH Rej 881 PUTD</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Approval Reference</div>
                    <div class="col-8">
                       : 
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Requested approval rating/Form 11 dated</div>
                    <div class="col-8">
                        : 
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Other approvals held (if app)</div>
                    <div class="col-8">
                        : 
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Address of facility amto-audited</div>
                    <div class="col-8">: Sel Latihan Teknikal,Cawangan Latihan Aviasi, Rejimen 881 PUTD, Kem Mahkota, 86000, KLUANG, Johor</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">amto-audit Serial No</div>
                    <div class="col-8">: Siri 84/44</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date(s) of amto-audit(s)</div>
                    <div class="col-8">
                    : 40/08/4044 - 44/08/4044
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">amto-audit reference(s)</div>
                    <div class="col-8">:</div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Persons interviewed</div>
                    <div class="col-8">
                        : 
                    </div>
                </div>

                <div class="row my-4">
                    <div class="col-4">Date of MSTAR Form 22 Part 1 completion</div>
                    <div class="col-8">
                        : 
                    </div>
                </div>
                
                <div class="row my-4">
                    <div class="col-4">DGTA amto-auditor</div>
                    <div class="col-8">
                        : 
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary" onclick="toggleCards()">Edit <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
        <?php elseif($part == 2): ?>
            <div class="btn-group my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn button-light-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
            </div>
            <!--Edit Card--->
            <div class="card" id="editCard" style="display:none;">
                <div class="card-header bg-secondary">PART  2 : MSTAR 147 COMPLIANCE/SURVEILLANCE amto-audit REVIEW</div>
                <div class="card-body">
                    <div>
                        <div class="d-flex justify-content-end my-2">
                            <button class="btn btn-primary" id="addSubPara"><i class="fa fa-plus me-3" aria-hidden="true"></i>Add Sub Para</button>
                        </div>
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
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-3 mt-5 row">
                            <label class="col-3">Date :</label>
                            <div class="col-9"><input class="form-control" type="date"></div>
                        </div>

                        <div class="row my-4">
                            <div class="col-3">Add Signature</div>
                            <div class="col-9">
                                <div id="signContainer">
                                    <!-- Dynamic inputs will be added here -->
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary mt-2" onclick="addSign()"><i class="fa fa-plus"></i></button>
                                    <button type="button" class="btn btn-secondary mt-2" onclick="removeSign()"><i class="fa fa-minus"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 mt-5 row">
                            <div class="d-flex justify-content-end"><button class="btn btn-primary">Confirm</button></div>
                        </div>

                    </div>
                </div>
            </div>

            <!--View Card-->
            <div class="card" id="viewCard" >
                <div class="card-body">
                    <div class="d-flex justify-content-center mb-5">
                        <h3><b>PART 2: MSTAR 147 Compliance/Surveillance amto-audit Review</b></h3>
                    </div>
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
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-3 mt-5 row">
                            <label class="col-3">Date</label>
                            <div class="col-9">:</div>
                        </div>

                        <div class="row my-4">
                            <div class="col-3">DGTA amto-auditor</div>
                            <div class="col-9">
                                :
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" onclick="toggleCards()">Edit <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
                        </div>

                    </div>
                </div>
            </div>
            <?php elseif($part == 3): ?>
            <div class="btn-group my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn button-light-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
            </div>
            <!--Edit Card-->
            <div class="card" id="editCard" style="display:none;">
                <div class="card-header bg-secondary">
                    PART 3: COMPLIANCE WITH MSTAR 147 MAINTENANCE TRAINING ORGANISATION EXPOSITION (MTOE)
                </div>
                <div class="card-body">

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
                                        <input id="checkbox1" type="checkbox">
                                        <label for="checkbox1"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.2</td>
                                <td>Purpose of MTOE</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox2" type="checkbox">
                                        <label for="checkbox2"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.3</td>
                                <td>Management of this MTOE</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox3" type="checkbox">
                                        <label for="checkbox3"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.4</td>
                                <td>Condition of Use</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox4" type="checkbox">
                                        <label for="checkbox4"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.5</td>
                                <td>List of Abbreviations Used</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox5" type="checkbox">
                                        <label for="checkbox5"></label>
                                    </div>  
                                </td>
                            </tr>
                            <tr>
                                <td>1.6</td>
                                <td>Definitions</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox6" type="checkbox">
                                        <label for="checkbox6"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.7</td>
                                <td>Scope and Level of Approved Training</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox7" type="checkbox">
                                        <label for="checkbox7"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.8</td>
                                <td>Training Description</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox8" type="checkbox">
                                        <label for="checkbox8"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.9</td>
                                <td>Award and Retention of AMTO Certification</td>  
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox9" type="checkbox">
                                        <label for="checkbox9"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.10</td>
                                <td>Changes to AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox10" type="checkbox">
                                        <label for="checkbox10"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.11</td>
                                <td>Duration of AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox11" type="checkbox">
                                        <label for="checkbox11"></label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>1.12</td>
                                <td>Termination of AMTO Certification</td>
                                <td class="text-center">
                                    <div class="checkbox checkbox-dashed-primary">
                                        <input id="checkbox12" type="checkbox">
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
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>MTOE Amendment</label>
                        </div>
                        <div class="col-9">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>Signature</label>
                        </div>
                        <div class="col-9">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>Date of MSTAR Form 22 Part 3 completion</label>
                        </div>
                        <div class="col-9">
                            <input class="form-control" type="date">
                        </div>
                    </div>

                    <div class="mb-3 mt-5 row">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--View Card-->
            <div class="card" id="viewCard">
                <div class="card-body">
                    <div class="d-flex justify-content-center mb-4">
                        <h4><b>PART 3: COMPLIANCE WITH MSTAR 147 MAINTENANCE TRAINING ORGANISATION EXPOSITION (MTOE)</b></h4>
                    </div>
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
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.2</td>
                                <td>Purpose of MTOE</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.3</td>
                                <td>Management of this MTOE</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.4</td>
                                <td>Condition of Use</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.5</td>
                                <td>List of Abbreviations Used</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.6</td>
                                <td>Definitions</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.7</td>
                                <td>Scope and Level of Approved Training</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.8</td>
                                <td>Training Description</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.9</td>
                                <td>Award and Retention of AMTO Certification</td>  
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.10</td>
                                <td>Changes to AMTO Certification</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.11</td>
                                <td>Duration of AMTO Certification</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
                                </td>
                            </tr>
                            <tr>
                                <td>1.12</td>
                                <td>Termination of AMTO Certification</td>
                                <td class="text-center">
                                    <i class="fa fa-check text-success"></i>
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
                            :
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>MTOE Amendment</label>
                        </div>
                        <div class="col-9">
                            :
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>DGTA amto-auditor Signature</label>
                        </div>
                        <div class="col-9">
                            :
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-3">
                            <label>Date of MSTAR Form 22 Part 3 completion</label>
                        </div>
                        <div class="col-9">
                            :
                        </div>
                    </div>

                    <div class="mb-3 mt-5 row">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" onclick="toggleCards()">Edit <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>
            </div>


            <?php elseif($part == 4): ?>
            <div class="btn-group my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn button-light-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
            </div>
   
            <!--Edit Card-->
            <div class="card" id="editCard">
                <div class="card-header bg-secondary">Part 4: Findings regarding MSTAR 147 compliance Status</div>
                <div class="card-body">
                    <div class="mt-3">
                        <div class="d-flex justify-content-end my-3">
                            <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['amto-audit/new-findings']) ?>'">
                                <i class="fa fa-plus me-3" aria-hidden="true"></i>Create Findings
                            </button>
                        </div>
                        <div class="mb-3">
                            <table class="table table-border bordered checkbox-td-width">
                                <thead class="bg-light">
                                    <tr>
                                        <td>Findings</td>
                                        <td>Part 2 or 3 ref.</td>
                                        <td>amto-audit Reference(s) Findings</td>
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
                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal" data-finding="Open Finding" data-id="1">
                                            Upload Open Finding
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#uploadModal" data-finding="Closed Finding" data-id="1">
                                            Upload Closed Finding
                                        </button>
                                    </td>
                                    <td>21/10/2024</td>
                                    <td>
                                        <?= Html::a('OPEN', ['amto-audit/part-4-details', 'status' => 'open'], ['class' => 'text-danger']) ?>
                                    </td>
                                </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>147.A.105(l)</td>
                                        <td>Evaluation Procedure</td>
                                        <td>
                                            <div class="col-12">
                                                <a href="<?= Yii::getAlias('@web') ?>/uploads/dummy.pdf" class="btn btn-primary btn-sm" target="_blank">
                                                    Open Finding
                                                </a>

                                                <a href="<?= Yii::getAlias('@web') ?>/uploads/dummy.pdf" class="btn btn-secondary btn-sm" target="_blank">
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
            <div class="btn-group my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn button-light-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
            </div>
            <!--Edit Card-->
            <div class="card" id="editCard" style="display:none;">
                <div class="card-header bg-secondary">PART 5: MSTAR 147 APPROVAL OR CONTINUED APPROVAL OR CHANGE RECOMMENDATION </div>
                <div class="card-body">
                    <div class="row my-4">
                        <div class="col-4">Name Of Organisation</div>
                        <div class="col-8">:  Sekolah Sistem Pesawat 4109 LOH Rej 881 PUTD</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval Reference</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">amto-audit reference(s)</div>
                        <div class="col-8">:  DGTA.2I3/8/10 dated 11 Jul 24</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div>
                        <div class="radio radio-primary">
                            <input id="radioinline1" type="radio" name="radio1" value="option1">
                            <label for="radioinline1">Or, it is recommended that the MSTAR 147 scope of approval specified in MSTAR Form 11 referenced ... To be continued</label>
                        </div>

                        <div class="row my-4">
                            <div class="col-4">Applicable MSTAR 147 amendment status</div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div class="row my-4">
                            <div class="col-4">Name & Signature of recommending DGTA Lead amto-auditor   </div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>
                        
                        <div class="row my-4">
                            <div class="col-4">DGTA Control Office</div>
                            <div class="col-8">
                                <input class="form-control" type="text">
                            </div>
                        </div>

                        <div class="row my-4">
                            <div class="col-4">Date of recommendation</div>
                            <div class="col-8">
                                <input class="form-control" type="date">
                            </div>
                        </div>

                        <div class="row my-4">
                            <div class="col-4">MSTAR Form 22 review (quality check)</div>
                            <div class="col-8">
                                <input class="form-control" type="date">
                            </div>
                        </div>

                        <div class="mb-3 mt-5 row">
                            <div class="d-flex justify-content-end"><button class="btn btn-primary">Submit</button></div>
                        </div>
                    </div>

                </div>
            </div>

              <!--View Card-->
            <div class="card" id="viewCard" >
                <div class="card-header bg-secondary">PART 5: MSTAR 147 APPROVAL OR CONTINUED APPROVAL OR CHANGE RECOMMENDATION </div>
                <div class="card-body">
                    <div class="row my-4">
                        <div class="col-4">Name Of Organisation</div>
                        <div class="col-8">:  Sekolah Sistem Pesawat 4109 LOH Rej 881 PUTD</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval Reference</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">amto-audit reference(s)</div>
                        <div class="col-8">:  DGTA.2I3/8/10 dated 11 Jul 24</div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div>
                    <div class="radio radio-primary">
                        <input id="radioinline1" type="radio" name="radio1" value="option1">
                        <label for="radioinline1">Or, it is recommended that the MSTAR 147 scope of approval specified in MSTAR Form 11 referenced ... To be continued</label>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Name & Signature of recommending DGTA Lead amto-auditor   </div>
                        <div class="col-8">
                            :
                        </div>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-4">DGTA Control Office</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of recommendation</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">MSTAR Form 22 review (quality check)</div>
                        <div class="col-8">
                            :
                        </div>
                    
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" onclick="toggleCards()">Edit <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
                    </div>
                </div>
                    
            </div>
            <?php elseif($part == 6): ?>
            <div class="btn-group my-3" role="group" aria-label="Basic example">
                <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn button-light-secondary">Part 6</a>
                <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn btn-secondary">Closure</a>
            </div>
            <!--Edit Card-->
            <div class="card" id="editCard" style="display:none;">
                <div class="card-header bg-secondary">PART 5: MSTAR 147 APPROVAL OR CONTINUED APPROVAL OR CHANGE RECOMMENDATION </div>
                <div class="card-body">
                    <div class="row my-4">
                        <div class="col-4">Board Of State Technical Airworthiness Reference</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval</div>
                        <div class="col-8">
                            <div class="form-group m-b-0 m-checkbox-inline">
                                <div class="radio radio-primary">
                                    <input id="radioinline1" type="radio" name="radio1" value="option1">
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
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="text-start my-5">
                        <p>The following MSTAR 147 scope and level of approval or continued approval for this organisation :</p>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Scope of Training</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Level of Training</div>
                        <div class="col-8">
                            <input class="form-control" type="text">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Effective</div>
                        <div class="col-8">
                            <input class="form-control" type="date">
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Expiry</div>
                        <div class="col-8">
                            <input class="form-control" type="date">
                        </div>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-4">Remarks</div>
                        <div class="col-8">
                            <textarea class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                    <button class="btn btn-primary">Confirm</button>
                    </div>
                </div>
            </div>

            <!--View Card-->
            <div class="card" id="viewCard">
                <div class="card-header bg-secondary">PART 5: MSTAR 147 APPROVAL OR CONTINUED APPROVAL OR CHANGE RECOMMENDATION </div>
                <div class="card-body">
                    <div class="row my-4">
                        <div class="col-4">Board Of State Technical Airworthiness Reference</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Approval</div>
                        <div class="col-8">
                            <div class="form-group m-b-0 m-checkbox-inline">
                                <div class="radio radio-primary">
                                    <input id="radioinline1" type="radio" name="radio1" value="option1">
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
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Applicable MSTAR 147 amendment status</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="text-start my-5">
                        <p>The following MSTAR 147 scope and level of approval or continued approval for this organisation :</p>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Scope of Training</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Level of Training</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Effective</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="row my-4">
                        <div class="col-4">Date of Expiry</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-4">Remarks</div>
                        <div class="col-8">
                            :
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" onclick="toggleCards()">Edit <i class="fa fa-pencil-square-o ms-2" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <?php elseif($part == 7): ?>
                <div class="btn-group my-3" role="group" aria-label="Basic example">
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 1]) ?>" class="btn btn-secondary">Part 1</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 2]) ?>" class="btn btn-secondary">Part 2</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 3]) ?>" class="btn btn-secondary">Part 3</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 4]) ?>" class="btn btn-secondary">Part 4</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 5]) ?>" class="btn btn-secondary">Part 5</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 6]) ?>" class="btn btn-secondary">Part 6</a>
                    <a href="<?= Url::to(['amto-audit/update', 'part' => 7]) ?>" class="btn button-light-secondary">Closure</a>
                </div>

                <div class="card" id="viewCard">
                <div class="card-header bg-secondary">Closure confirmation</div>
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-4">
                            Signature
                        </div>
                        <div class="col-8">
                            <input type="text" class="form-control" placeholder="enter id no">
                        </div>
                        <div class="d-flex justify-content-end my-4">
                            <button class="btn btn-primary" onclick="alert('confirm your action ?')">Confirm</button>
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

<script>
    function toggleCards() {
        let editCard = document.getElementById("editCard");
        let viewCard = document.getElementById("viewCard");

        if (editCard.style.display === "none") {
            editCard.style.display = "block";
            viewCard.style.display = "none";
        } else {
            editCard.style.display = "none";
            viewCard.style.display = "block";
        }
    }
</script>

<script>
document.getElementById('uploadModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var findingType = button.getAttribute('data-finding');
    var findingId = button.getAttribute('data-id');

    document.getElementById('uploadModalLabel').textContent = 'Upload ' + findingType;
    document.getElementById('findingTypeInput').value = findingType;
    document.getElementById('findingIdInput').value = findingId;
});
</script>
