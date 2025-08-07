<?php

use yii\helpers\Url;


$userlevel = Yii::$app->user->identity->level ?? 'default'; // Get user level, default if not set

// Mapping user levels to URLs
$urls = [
  'Admin' => 'amto-new-admin/index',
  'PS1'   => 'amto-new-ps1/index',
  'PS2'   => 'amto-new-ps2/index',
  'default' => 'amto-new-admin/index' // Default fallback
];

// Determine the correct URL
$newUrl = Url::to([$urls[$userlevel] ?? $urls['default']]);

$bugReportUrls = in_array($userlevel, ['director', 'PS1', 'PS2', 'Admin'])
  ? ['bug-report/create']
  : ['bug-report/index'];

?>
<div class="sidebar-wrapper" data-layout="stroke-svg">
  <div>
    <div class="logo-wrapper"><a href="<?= Url::to(['site/index']) ?>"><img class="img-fluid" src="<?= Url::to('@web/images/dgta-resized.png') ?>" alt=""></a>
      <div class="back-btn"><i class="fa fa-angle-left"></i></div>
      <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
    </div>
    <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid" src="theme/assets/images/logo/logo-icon.png" alt=""></a></div>
    <nav class="sidebar-main">
      <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
      <div id="sidebar-menu">
        <ul class="sidebar-links" id="simple-bar">
          <li class="back-btn">
            <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
          </li>
          <li class="pin-title sidebar-main-title">
            <div>
              <h6>Pinned</h6>
            </div>
          </li>

          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(['site/index']) ?>">
              <i class="fa fa-home" style="color:white; margin-right:10px; font-size:18px;"></i>
              <span>Dashboard</span>
            </a>
          </li>

          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(['buletin/index']) ?>">
              <i class="fa fa-newspaper-o" style="color:white; margin-right:10px; font-size:15px;"></i>
              <span>Buletin</span>
            </a>
          </li>

          <li class="sidebar-list">
            <i class="fa fa-thumb-tack"></i>
            <a class="sidebar-link sidebar-title" href="#">
              <i class="fa fa-lightbulb-o" style="color:white; margin-right:10px; font-size:15px;"></i>
              <span>Publication</span>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a class="submenu-title" href="javascript:void(0)">MSTAM<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'Manual', 'department' => 'MSTAM']) ?>">Manual</a></li>
                </ul>
              </li>

              <li><a class="submenu-title" href="javascript:void(0)">AAER<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'form', 'department' => 'AAER']) ?>">Form</a></li>
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'Manual', 'department' => 'AAER']) ?>">Manual</a></li>
                </ul>
              </li>

              <li><a class="submenu-title" href="javascript:void(0)">AAMR<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'form', 'department' => 'AAMR']) ?>">Form</a></li>
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'Manual', 'department' => 'AAMR']) ?>">Manual</a></li>
                </ul>
              </li>

              <li><a class="submenu-title" href="javascript:void(0)">TAQR<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'form', 'department' => 'TAQR']) ?>">Form</a></li>
                  <li><a href="<?= Url::to(['publication/index', 'type' => 'Manual', 'department' => 'TAQR']) ?>">Manual</a></li>
                </ul>
              </li>
            </ul>
          </li>


          <!-- Multi-level sidebar -->
          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title" href="#">
              <i class="fa fa-calendar" style="color:white; margin-right:10px; font-size:15px;"></i>
              <span>Schedule</span>
            </a>
            <ul class="sidebar-submenu">
              <li><a href="<?= Url::to(['calendar/index']) ?>">Calendar</a></li>
              <li><a href="<?= Url::to(['list-planning/index']) ?>">List Planning</a></li>
            </ul>
          </li>

          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(['maintenance/index-aaer']) ?>">
              <i class="fa fa-wrench" style="color:white; margin-right:10px;  font-size:15px;"></i>
              <span>AAER</span>
            </a>
          </li>

          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(['maintenance/index-aamr']) ?>">
              <i class="fa fa-cog" style="color:white; margin-right:10px;  font-size:15px;"></i>
              <span>AAMR</span>
            </a>
          </li>

          <li class="sidebar-list">
            <i class="fa fa-thumb-tack"></i>
            <a class="sidebar-link sidebar-title" href="#">
              <i class="fa fa-book" style="color:white; margin-right:10px; font-size:15px;"></i>
              <span>TAQR</span>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a class="submenu-title" href="javascript:void(0)">AMTO<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['amto-new/index']) ?>">New Application</a></li>
                  <li><a href="<?= Url::to(['amto-curr-holder/index']) ?>">Current Holder</a></li>
                  <li><a href="<?= Url::to(['amto-expand/index']) ?>">Expand / Changes</a></li>
                  <li><a href="<?= Url::to(['amto-audit/index']) ?>">Audit Activities</a></li>
                </ul>
              </li>

              <li><a class="submenu-title" href="javascript:void(0)">SAML<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['saml-applications/index-sna']) ?>">New Application</a></li>
                  <li><a href="<?= Url::to(['saml-applications/index-sch']) ?>">Current Holder</a></li>
                  <li><a href="<?= Url::to(['saml-applications/index-approval']) ?>">Approval</a></li>
                </ul>
              </li>

              <li><a class="submenu-title" href="javascript:void(0)">BIPKT<span class="sub-arrow"><i class="fa fa-angle-right"></i></span></a>
                <ul class="nav-sub-childmenu submenu-content">
                  <li><a href="<?= Url::to(['bipkt-list/index']) ?>">Approval LSTA</a></li>
                  <li><a href="<?= Url::to(['bipkt-archive/index']) ?>">File Archive</a></li>
                </ul>
              </li>

            </ul>
          </li>



          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(['maintenance/index-sss']) ?>">
              <i class="fa fa-id-card-o" style="color:white; margin-right:10px;  font-size:15px;"></i>
              <span>SSS</span>
            </a>
          </li>

          <!--Multi level sidebar-->
          <li class="sidebar-list">
            <i class="fa fa-thumb-tack"></i>
            <a class="sidebar-link sidebar-title" href="#">
              <i class="fa fa-cogs" style="color:white; margin-right:10px;  font-size:15px;"></i>
              <span>Administration</span>
            </a>
            <ul class="sidebar-submenu">
              <li><a href="<?= Url::to(['user-account/index']) ?>">User Account</a></li>
              <li><a href="<?= Url::to(['department/index']) ?>">Department</a></li>
              <li><a href="<?= Url::to(['digital-signature/index']) ?>">Digital Signature</a></li>
              <li><a href="<?= Url::to(['booking-room/index']) ?>">Booking Room</a></li>
            </ul>
          </li>

          <li class="sidebar-list">
            <a class="sidebar-link sidebar-title link-nav" href="<?= Url::to(($bugReportUrls)) ?>">
              <i class="icofont icofont-bug" style="color:white; margin-right:10px;  font-size:15px;"></i>
              <span>Trouble Ticket</span>
            </a>
          </li>

        </ul>
      </div>
      <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </nav>
  </div>
</div>