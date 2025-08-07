<?php

use yii\helpers\Url;
?>

<div class="card">
    <div class="card-header">
    <h4>New Audit</h4>
    </div>
    <form class="form theme-form">
    <div class="card-body custom-input p-5">
        <div class="row">
        <div class="col">
            <div class="mb-3 row">
                <label class="col-sm-3">Organisation</label>
                <div class="col-sm-9">
                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                        <option value="">-</option>
                        <option value="CO">Aerospace 1</option>
                        <option value="CO">Aerospace 2</option>
                        <option value="SAO">Aerospace 3</option>
                    </select>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-3">Type Of Audit</label>
                <div class="col-sm-9">
                    <select class="form-select btn-square digits" id="orgSelect" onchange="updateOrgType()">
                        <option value="">-</option>
                        <option value="CO">Initial</option>
                        <option value="CO">Compliance</option>
                        <option value="SAO">Surveillance</option>
                    </select>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-3">Address Of Facility Audited</label>
                <div class="col-sm-9">
                    <textarea class="form-control" row="6"></textarea>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-3">Audit Serial Number</label>
                <div class="col-sm-9">
                    <input class="form-control" type="text">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-3">Date Audit</label>
                <div class="col-sm-4">
                    <input class="form-control" type="date">
                </div>
                <div class="col-sm-1 d-flex align-items-center justify-content-center">
                    <p class="text-center"><strong>-</strong></p>
                </div>
                <div class="col-sm-4">
                    <input class="form-control" type="date">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-3">Audit Reference</label>
                <div class="col-sm-9">
                    <input class="form-control" type="file">
                </div>
            </div>

            <div class="row my-5">
                <div class="col-6">
                    <div class="mb-3 row">
                        <label class="col-sm-3">Lead Auditor</label>
                        <div class="col-9">
                            <div id="leadAuditorContainer">
                                <!-- Dynamic inputs will be added here -->
                            </div>
                            <button type="button" class="btn btn-primary mt-2" onclick="addLeadAuditor()"><i class="fa fa-plus"></i></button>
                            <button type="button" class="btn btn-secondary mt-2" onclick="removeLeadAuditor()"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="mb-3 row">
                        <label class="col-sm-3">Auditor</label>
                        <div class="col-9">
                            <div id="auditorContainer">
                                <!-- Dynamic inputs will be added here -->
                            </div>
                            <button type="button" class="btn btn-primary mt-2" onclick="addAuditor()"><i class="fa fa-plus"></i></button>
                            <button type="button" class="btn btn-secondary mt-2" onclick="removeAuditor()"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <div class="col-sm-9 offset-sm-3">
            <button class="btn btn-primary me-3" type="submit" onclick="alert('Form submission not allowed on demo version');return false;">Submit</button>
            <button class="btn btn-light" type="button" onclick="window.location.href='<?= Url::to(['audit/index']) ?>';">
                Cancel
            </button>
        </div>
    </div>
    </form>
</div>

<script>

    function updateOrgType() {
        let select = document.getElementById("orgSelect");
        let orgType = document.getElementById("orgType");

        if(select.value === "CO") {
            orgType.placeholder = "Commercial Organisation";
        } else if (select.value === "SAO") {
            orgType.placeholder = "State Aircraft Operator";
        } else {
            orgType.placeholder = "Select an organisation";
        }
    }

    

</script>

<script>
    function addLeadAuditor() {
        let container = document.getElementById('leadAuditorContainer');
        let input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control mb-2';
        input.placeholder = 'Enter Staff ID';
        container.appendChild(input);
    }

    function removeLeadAuditor() {

        let container = document.getElementById('leadAuditorContainer');
        if (container.lastChild) {
            container.removeChild(container.lastChild);
        }
    }
</script>

<script>
    function addAuditor() {
        let container = document.getElementById('auditorContainer');
        let input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control mb-2';
        input.placeholder = 'Enter Staff ID';
        container.appendChild(input);
    }

    function removeAuditor() {
        let container = document.getElementById('auditorContainer');
        if(container.lastChild) {
            container.removeChild(container.lastChild);
        }
    }
</script>