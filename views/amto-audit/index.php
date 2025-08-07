<?php
use yii\helpers\Url;

$userLevel = Yii::$app->user->identity->level ?? null;
?>
<!-- Form Modal -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Choose a Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
            <p>Select the form you want to open:</p>
            <div class="d-flex justify-content-center gap-3">
                <button class="btn btn-primary" onclick="openPDF('form-4.pdf')">Form 4</button>
                <button class="btn btn-secondary" onclick="openPDF('form-12.pdf')">Form 12</button>
            </div>
       </div>
    </div>
  </div>
</div>

<!-- Update Form Modal -->
<div class="modal fade" id="updateFormModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Update Form</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
            <div class="d-flex flex-column justify-content-center">
                <label>Form 4</label>
                <input class="form-control mb-3" id="formFile" type="file">
                <label>Form 12</label>
                <input class="form-control mb-3" id="formFile" type="file">
                <button class="btn btn-primary" onclick="alert('Form submission is not allowed in demo version')">Submit</button>
            </div>
       </div>
    </div>
  </div>
</div>

<!-- Update Formal Instrument Modal -->
<div class="modal fade" id="updateFormalInstrumentModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Update Formal Instrument</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
            <div class="d-flex flex-column justify-content-center">
                <label>Formal Instrument</label>
                <input class="form-control mb-3" id="formFile" type="file">
                <button class="btn btn-primary" onclick="alert('Form submission is not allowed in demo version')">Submit</button>
            </div>
       </div>
    </div>
  </div>
</div>



<!-- Zero Configuration  Starts-->
<div class="col-sm-12">
    <div class="card">
      <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>Audit List</h4>
                <!-- <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['audit/create'])?>'" type="button" data-bs-toggle="tooltip" data-bs-original-title="btn btn-primary">New Audit<i class="fa fa-plus" style="color:white; margin-left:10px; font-size:12px;"></i></button> -->
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive theme-scrollbar">
                <table class="display" id="basic-1">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Type Of Audit</th>
                        <th>Audit Serial No.</th>
                        <th>Organisation</th>
                        <th>Date Audit</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                        <td>1.</td>
                        <td>Initial Compliance</td>
                        <td>84/24</td>
                        <td>Sekolah Sistem Pesawat 4109 LOH Rej 881 PUTD</td>
                        <td>20/08/2024</td>
                        <td>
                            <button class="btn btn-danger" type="button" onclick="window.open('<?= Url::to(['']) ?>', '_blank')" data-bs-toggle="tooltip" data-bs-original-title="btn btn-light">
                                <span class="text-light">Open</span>
                            </button>
                        </td>
                        <td class="text-center">
                            <a href="<?= Url::to(['amto-audit/update']) ?>" class="text-success me-2" data-bs-toggle="tooltip" title="View">
                                <i class="fa fa-pencil-square-o fa-lg" aria-hidden="true"></i>
                            </a>
                            <a href="<?= Url::to(['amto-audit/view']) ?>" class="text-danger me-2" data-bs-toggle="tooltip" title="View">
                                <i class="fa fa-trash fa-lg"></i>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>Initial Compliance</td>
                        <td>87/25</td>
                        <td>Gading Kasturi Sdn Bhd</td>
                        <td>8/1/25</td>
                        <td>
                            <button class="btn btn-success" type="button" data-bs-toggle="tooltip" data-bs-original-title="btn btn-light">
                                <span class="text-light">Closed</span>
                            </button>
                        </td>
                        <td class="text-center">
                            <a href="<?= Url::to(['amto-audit/view']) ?>" class="text-primary me-2" data-bs-toggle="tooltip" title="View">
                                <i class="fa fa-eye fa-lg"></i>
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<!-- Zero Configuration  Ends-->

<script>
    function showModal() {
        var myModal = new bootstrap.Modal(document.getElementById('formModal'));
        myModal.show();
    }

    function showUpdateFormModal() {
        var myModal = new bootstrap.Modal(document.getElementById('updateFormModal'));
        myModal.show();
    }

    function showUpdateFormalInstrumentModal() {
        var myModal = new bootstrap.Modal(document.getElementById('updateFormalInstrumentModal'));
        myModal.show();
    }

    function openPDF(filename) {
        let filePath = '<?= Yii::getAlias("@web")?> /documents/TAQR/' + filename;
        window.open(filePath, '_blank');
    }
</script>
