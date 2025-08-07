<!-- Container-fluid starts-->
<div class="container-fluid dashboard-4">
  <div class="row">
    <div class="col-7">
      <div class="col-12">
        <!--top-left-->
        <?= $this->render('dashboard-content/top-left', [
          'departmentCount' => $departmentCount,
          'totalUser' => $totalUser,
        ]) ?>
      </div>
      <div class="col-12">
        <?= $this->render('dashboard-content/middle-left', [
          'buletins' => $buletins,
        ]) ?>
      </div>
    </div>
    <!--right column-->
    <div class="col-5">
      <div class="col-12">
        <!--top right-->
        <?= $this->render('dashboard-content/calendar', [
          'events' => $events // ← pass it in
        ]) ?>

      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header card-no-border pb-0">
          <div class="header-top">
            <h4>Audit Achievement Overview Year</h4>
            <div class="dropdown icon-dropdown">
              <button class="btn dropdown-toggle" id="userdropdown14" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
              <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown14"><a class="dropdown-item" href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
            </div>
          </div>
        </div>
        <div class="card-body sale-statistic px-4 py-5">
          <div id="chart-dash-2-line"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Container-fluid Ends-->