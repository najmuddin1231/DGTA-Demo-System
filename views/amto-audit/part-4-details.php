<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>
<?php if($status == 'open'): ?>
<div class="card" id="editCard">
    <div class="card-header bg-secondary">
        <div class="d-flex justify-content-between">    
            PART 4: FINDINGS REGARDING MSTAR 147 COMPLIANCE STATUS <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-4.pdf') ?>', '_blank')"><span class="me-2">Print</span> <i class="fa fa-print"></i></button>
        </div>
    </div>
    <div class="card-body p-5">
        <div class="row my-4">
            <div class="col-4">Part 2 or 3 ref.</div>
            <div class="col-8">:  147.A.105(c)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Description</div>
            <div class="col-8">:  #1 - Introduction slide by Regiment 881, PUTD.<br>
            #2 - MTOE (Part 2, Para 2.4.1).<br>
            #3 - 881PUTD/CWGAVIASI. 500-5/9/513/TIM (Para 2, Para 2.3)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Audit reference(s) findings</div>
            <div class="col-8">:  Audit found insufficient actual key personnel in organisation (8 personnel) as presented in Ref. #1 which contradict with minimum number established in Ref. #2 and Ref. #3 (15 personnel)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">CAR Category / Level</div>
            <div class="col-8">:  Level 2</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Correction Action Request:</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Due</div>
            <div class="col-8">:  21/10/2024</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Closed</div>
            <div class="col-8">:  -</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Reference</div>
            <div class="col-8">:  -</div>
        </div>

        <div class="row my-4">
            <div class="col-4">DGTA Auditor Signature</div>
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

<div class="card" id="editCard">
    <div class="card-header bg-primary">
        <div class="d-flex justify-content-between">    
            PART 4: Auditee Corrective Action Request (CAR) Response
        </div>
    </div>
    <div class="card-body p-5">
        <div class="row my-4">
            <div class="col-4">Comments</div>
            <div class="col-8"><textarea class="form-control"></textarea></div>
        </div>
        <div class="row my-4">
            <div class="col-4">Attachment</div>
            <div class="col-8"><input type="file" class="form-control"></div>
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-success">Close</button>
        </div>
    </div>
</div>
<?php elseif($status == 'close'): ?>
    <div class="card" id="editCard">
    <div class="card-header bg-secondary">
        <div class="d-flex justify-content-between">    
            PART 4: FINDINGS REGARDING MSTAR 147 COMPLIANCE STATUS <button class="btn btn-square btn-success" onclick="window.open('<?= Url::to('@web/documents/TAQR/audit-part-4.pdf') ?>', '_blank')"><span class="me-2">Print</span> <i class="fa fa-print"></i></button>
        </div>
    </div>
    <div class="card-body p-5">
        <div class="row my-4">
            <div class="col-4">Part 2 or 3 ref.</div>
            <div class="col-8">:  147.A.105(c)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Description</div>
            <div class="col-8">:  #1 - Introduction slide by Regiment 881, PUTD.<br>
            #2 - MTOE (Part 2, Para 2.4.1).<br>
            #3 - 881PUTD/CWGAVIASI. 500-5/9/513/TIM (Para 2, Para 2.3)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Audit reference(s) findings</div>
            <div class="col-8">:  Audit found insufficient actual key personnel in organisation (8 personnel) as presented in Ref. #1 which contradict with minimum number established in Ref. #2 and Ref. #3 (15 personnel)</div>
        </div>

        <div class="row my-4">
            <div class="col-4">CAR Category / Level</div>
            <div class="col-8">:  Level 2</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Correction Action Request:</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Due</div>
            <div class="col-8">:  21/10/2024</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Date Closed</div>
            <div class="col-8">:  -</div>
        </div>

        <div class="row my-4">
            <div class="col-4">Reference</div>
            <div class="col-8">:  -</div>
        </div>

        <div class="row my-4">
            <div class="col-4">DGTA Auditor Signature</div>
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

<div class="card" id="editCard">
    <div class="card-header bg-primary">
        <div class="d-flex justify-content-between">    
            PART 4: Auditee Corrective Action Request (CAR) Response
        </div>
    </div>
    <div class="card-body p-5">
        <div class="row my-4">
            <div class="col-4">Comments</div>
            <div class="col-8"><textarea class="form-control" disabled>Response submitted in time</textarea></div>
        </div>

        <div class="row my-4">
            <div class="col-4">Attachment</div>
            <div class="col-8 action">
                <a class="pdf" href="<?=  Url::to('@web/documents/TAQR/car-response.pdf');?>" target="_blank"><i class="icofont icofont-file-pdf me-2"></i>attachment.pdf</a>
            </div>
        </div>

    </div>
</div>

<?php endif;?>