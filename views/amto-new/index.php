<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<!-- Curriculum Modal -->
<div class="modal fade" id="curriculumModal" tabindex="-1" aria-labelledby="curriculumModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="curriculumModalLabel">Incomplete Curriculum Tasks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="curriculumModalBody">
        <!-- Dynamic pill badges will be added here -->
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalLabel">Curriculum Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex flex-wrap gap-2" id="statusModalBody">
        <!-- Pill badges will be injected here -->
      </div>
    </div>
  </div>
</div>

<!-- Applicant-specific Modal -->
<div class="modal fade" id="applicantStatusModal" tabindex="-1" aria-labelledby="applicantStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="applicantStatusModalLabel">Applicant Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex flex-wrap gap-2" id="applicantModalBody">
        <!-- Badges will be injected here -->
      </div>
    </div>
  </div>
</div>




<!-- Zero Configuration  Starts-->
<div class="col-sm-12">
  <div class="card">
    <div class="card-header">
      <div class="d-flex justify-content-between">
        <h4>AMTO New List</h4>
        <button class="btn btn-primary" onclick="window.location.href='<?= Url::to(['amto-new/create']) ?>'" type="button" data-bs-toggle="tooltip" data-bs-original-title="btn btn-primary">New Applicants<i class="fa fa-plus" style="color:white; margin-left:10px; font-size:12px;"></i></button>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive theme-scrollbar">
        <table class="display" id="basic-1">
          <thead>
            <tr>
              <th>No.</th>
              <th>Organisation</th>
              <th>Organisation Type</th>
              <th>Formal Instrument</th>
              <th>Sponsor Letter</th>
              <th>Form 4</th>
              <th>Form 12</th>
              <th>MTOE</th>
              <th>Curriculum</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Markas Udara TLDM</td>
              <td>State Aircraft Operator</td>
              <td><span class="badge rounded-pill bg-dark">Inapplicable</span></td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/sponsor-letter1.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/form4-1.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/Form12-1.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Url::to(['mtoe-complete']) ?>">
                  <span class="badge rounded-pill badge-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="#" data-bs-toggle="modal" data-bs-target="#statusModal">
                  <span class="badge rounded-pill badge-danger">Incomplete</span>
                </a>
              </td>
              <td>
                <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                <?= Html::a(
                  '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',

                ) ?>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>Aircraft PC-7 MK II System School</td>
              <td>State Aircraft Operator</td>
              <td><span class="badge rounded-pill bg-dark">Inapplicable</span></td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/sponsor-letter2.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/form4-2.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Yii::getAlias('@web/documents/TAQR/form12-2.pdf') ?>" target="_blank">
                  <span class="badge rounded-pill bg-success">Complete</span>
                </a>
              </td>
              <td>
                <a href="<?= Url::to(['applicant-pending']) ?>">
                  <span class="badge rounded-pill" style="background-color: #ffc107;">
                    Applicant-pending
                  </span>
                </a>
              </td>
              <td>
                <a href="#" data-bs-toggle="modal" data-bs-target="#applicantStatusModal">
                  <span class="badge rounded-pill badge-danger">Incomplete</span>
                </a>
              </td>
              <td>
                <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                <?= Html::a(
                  '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',

                ) ?>
              </td>
            </tr>
            <?php
            $no = 3;
            foreach ($amto_new_applicants as $amto_new_applicant):
            ?>
              <tr>
                <td><?= $no++ ?></td>

                <td>
                  <?= htmlspecialchars($amto_new_applicant->org_name) ?>
                </td>

                <td>
                  <?= htmlspecialchars($amto_new_applicant->org_type) ?>
                </td>

                <td>
                  <?php if ($amto_new_applicant->org_type === 'State Aircraft Operator'): ?>
                    <span class="badge rounded-pill bg-dark">Inapplicable</span>
                  <?php else: ?>
                    <?php if (!empty($amto_new_applicant->formal_instrument)): ?>
                      <a href="<?= Yii::getAlias('@web') . '/' . $amto_new_applicant->formal_instrument ?>" target="_blank">
                        <span class="badge rounded-pill badge-success">Complete</span>
                      </a>
                    <?php else: ?>
                      <a href="<?= Url::to(['update-document', 'type' => 'formal_instrument', 'id' => $amto_new_applicant->id]) ?>">
                        <span class="badge rounded-pill badge-info">Optional</span>
                      </a>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if ($amto_new_applicant->org_type === 'State Aircraft Operator'): ?>
                    <a href="<?= Url::to(['update-document', 'type' => 'sponsor_letter', 'id' => $amto_new_applicant->id]) ?>">
                      <span class="badge rounded-pill bg-info">Optional</span>
                    </a>
                  <?php else: ?>
                    <?php if (!empty($amto_new_applicant->sponsor_letter)): ?>
                      <a href="<?= Yii::getAlias('@web') . '/' . $amto_new_applicant->sponsor_letter ?>" target="_blank">
                        <span class="badge rounded-pill badge-success">Complete</span>
                      </a>

                    <?php else: ?>
                      <a href="<?= Url::to(['update-document', 'type' => 'sponsor_letter', 'id' => $amto_new_applicant->id]) ?>">
                        <span class="badge rounded-pill badge-danger">Incomplete</span>
                      </a>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if (!empty($amto_new_applicant->form_4)): ?>
                    <a href="<?= Yii::getAlias('@web') . '/' . $amto_new_applicant->form_4 ?>" target="_blank">
                      <span class="badge rounded-pill badge-success">Complete</span>
                    </a>
                  <?php else: ?>
                    <a href="<?= Url::to(['update-document', 'type' => 'form_4', 'id' => $amto_new_applicant->id]) ?>">
                      <span class="badge rounded-pill badge-danger">Incomplete</span>
                    </a>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if (!empty($amto_new_applicant->form_12)): ?>
                    <a href="<?= Yii::getAlias('@web') . '/' . $amto_new_applicant->form_12 ?>" target="_blank">
                      <span class="badge rounded-pill badge-success">Complete</span>
                    </a>
                  <?php else: ?>
                    <a href="<?= Url::to(['update-document', 'type' => 'form_12', 'id' => $amto_new_applicant->id]) ?>">
                      <span class="badge rounded-pill badge-danger">Incomplete</span>
                    </a>
                  <?php endif; ?>
                </td>

                <td>
                  <?php if ($amto_new_applicant->mtoe_status === 1): ?>
                    <a href=" " target="_blank">
                      <span class="badge rounded-pill badge-success">Complete</span>
                    </a>
                  <?php else: ?>
                    <a href="<?= Url::to(['mtoe']) ?>">
                      <span class="badge rounded-pill badge" style="background-color: #ffc107;">Applicant-Pending</span>
                    </a>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#curriculumModal" id="openCurriculumModal">
                    <span class="badge rounded-pill badge-danger">Incomplete</span>
                  </a>
                </td>


                <td>
                  <i class="fa fa-pencil text-success" aria-hidden="true"></i>
                  <?= Html::a(
                    '<i class="fa fa-trash text-danger" aria-hidden="true"></i>',
                    ['delete', 'id' => $amto_new_applicant->id],
                    [
                      'data' => [
                        'confirm' => 'Are you sure you want to delete this applicant?',
                        'method' => 'post',
                      ],
                      'style' => 'cursor: pointer;',
                      'title' => 'Delete',
                      'encode' => false, // Important: This allows HTML tags (the icon) to render properly
                    ]
                  ) ?>
                </td>
              </tr>

            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Zero Configuration  Ends-->

<?php
$js = <<<JS
document.getElementById('openCurriculumModal').addEventListener('click', function () {
    const container = document.getElementById('curriculumModalBody');
    container.innerHTML = '';

    const count = Math.floor(Math.random() * 5) + 1; // 1 to 5 badges
    for (let i = 1; i <= count; i++) {
        const link = document.createElement('a');
        link.href = 'curriculum';
        link.style.textDecoration = 'none';

        const badge = document.createElement('span');
        badge.className = 'badge rounded-pill bg-danger me-1 mb-1';
        badge.style.cursor = 'pointer';
        badge.textContent = 'Incomplete';

        link.appendChild(badge);
        container.appendChild(link);
    }
});

document.querySelector('[data-bs-target="#statusModal"]').addEventListener('click', function () {
    const container = document.getElementById('statusModalBody');
    container.innerHTML = ''; // Clear previous

    const statuses = [
        { text: 'Complete', class: 'bg-success', link: 'curriculum-complete' },
        { text: 'Complete', class: 'bg-success', link: 'curriculum-complete' },
        { text: 'PS2-Rework', class: 'bg-primary', link: 'curriculum-ps2-rework' },
        { text: 'PS1-Pending', class: 'bg-secondary', link: 'curriculum-ps1-pending' }
    ];

    statuses.forEach(status => {
        const link = document.createElement('a');
        link.href = status.link;
        link.style.textDecoration = 'none';

        const badge = document.createElement('span');
        badge.className = 'badge rounded-pill ' + status.class + ' me-1 mb-1';
        badge.style.cursor = 'pointer';
        badge.textContent = status.text;

        link.appendChild(badge);
        container.appendChild(link);
    });
});


document.querySelectorAll('[data-bs-target="#applicantStatusModal"]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
        const container = document.getElementById('applicantModalBody');
        container.innerHTML = '';

        const statuses = [
            { text: 'Complete', class: 'bg-success', link: 'curriculum-complete' },
            { text: 'Complete', class: 'bg-success', link: 'curriculum-complete' },
            { text: 'Applicant-Pending', class: 'bg-primary', link: 'applicant-pending' }
        ];

        statuses.forEach(status => {
            const link = document.createElement('a');
            link.href = status.link;
            link.style.textDecoration = 'none';

            const badge = document.createElement('span');
            badge.className = 'badge rounded-pill ' + status.class + ' me-1 mb-1';
            badge.style.cursor = 'pointer';
            badge.textContent = status.text;

            link.appendChild(badge);
            container.appendChild(link);
        });
    });
});

JS;

$this->registerJs($js);
?>

<script>
  function showUpdateFormModal() {
    var myModal = new bootstrap.Modal(document.getElementById('updateFormModal'));
    myModal.show();
  }
</script>