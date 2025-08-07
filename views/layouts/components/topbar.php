<?php

use yii\helpers\Url;
?>

<div class="row">
  <form class="form-inline search-full col" action="#" method="get">
    <div class="form-group w-100">
      <div class="Typeahead Typeahead--twitterUsers">
        <div class="u-posRelative">
          <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loadingtheme.</span></div><i class="close-search" data-feather="x"></i>
        </div>
        <div class="Typeahead-menu"></div>
      </div>
    </div>
  </form>
  <div class="header-logo-wrapper col-auto p-0">
    <div class="logo-wrapper"><a href="index.html"><img class="img-fluid" src=<?= Url::to('"theme/assets/images/logo/logo.png" alt=""></a') ?>></div>
    <div class="toggle-sidebar">
      <svg class="stroke-icon sidebar-toggle status_toggle middle">
        <use href="theme/assets/svg/icon-sprite.svg#toggle-icon"></use>
      </svg>
    </div>
  </div>
  <div class="nav-right col-xxl-8 col-xl-6 col-md-7 col-8 pull-right right-header p-0 ms-auto">
    <ul class="nav-menus">

      <li class="fullscreen-body"><span>
          <svg id="maximize-screen">
            <use href="<?= Url::to('@web/theme/assets/svg/icon-sprite.svg#full-screen') ?>"></use>
          </svg></span></li>
      <li>
        <div class="mode">
          <svg>
            <use href="<?= Url::to('@web/theme/assets/svg/icon-sprite.svg#moon') ?>"></use>
          </svg>
        </div>
      </li>
      <!-- <li class="onhover-dropdown">
                  <div class="notification-box">
                    <svg>
                      <use href="<?= Url::to('@web/theme/assets/svg/icon-sprite.svg#header-message') ?>"></use>
                    </svg><span class="badge rounded-pill badge-info">3 </span>
                  </div>
                  <div class="onhover-show-div notification-dropdown">
                    <h5 class="f-18 f-w-600 mb-0 dropdown-title">Messages             </h5>
                    <ul class="messages">
                      <li class="d-flex b-light1-primary gap-2"> 
                        <div class="flex-shrink-0"><img src=<?= Url::to('"theme/assets/images/dashboard-2/user/1.png" a') ?>lt="Graph"></div>
                        <div class="flex-grow-1"> <a href="private-chat.html">
                            <h6 class="font-primary f-w-600">Hackett Yessenia</h6></a>
                          <p>Hello Misstheme.&#128522;</p>
                        </div><span>2 hours</span>
                      </li>
                      <li class="d-flex b-light1-secondary gap-2"> 
                        <div class="flex-shrink-0"><img src=<?= Url::to('"theme/assets/images/dashboard-2/user/2.png" a') ?>lt="Graph"></div>
                        <div class="flex-grow-1"> <a href="private-chat.html">
                            <h6 class="font-secondary f-w-600">schneider Adan</h6></a>
                          <p>Wishing You a Happy Birthday Deartheme  🥳&#127882;</p>
                        </div><span>3 hours</span>
                      </li>
                      <li class="d-flex b-light1-success gap-2"> 
                        <div class="flex-shrink-0"><img src=<?= Url::to('"theme/assets/images/dashboard-2/user/3.png" a') ?>lt="Graph"></div>
                        <div class="flex-grow-1"> <a href="private-chat.html">
                            <h6 class="font-success f-w-600">Mahdi Gholizadeh</h6></a>
                          <p>Hello Dear!! This Theme Is Very beautiful</p>
                        </div><span>5 hours</span>
                      </li>
                      <li class="bg-transparent"><a class="f-w-700 btn btn-primary w-100" href="letter-box.html">View all</a></li>
                    </ul>
                  </div>
                </li> -->

      <li class="profile-nav onhover-dropdown px-0 py-0">
        <div class="d-flex profile-media align-items-center">
          <img class="img-30" src="<?= Url::to('@web/images/person_icon2.jpg') ?>" alt="">
          <div class="flex-grow-3 ms-2">
            <span>
              <?php
              $uid = Yii::$app->user->identity->id;
              $skip = [3000000, 3005780];
              echo (
                !in_array($uid, $skip)
                && !empty(Yii::$app->user->identity->rank)
              )
                ? Yii::$app->user->identity->rank . ' '
                : '';
              echo Yii::$app->user->identity->name;
              ?>
            </span>
            <p class="mb-0 font-outfit"><?= Yii::$app->user->identity->department->code ?><i class="fa fa-angle-down"></i></p>
          </div>
        </div>
        <ul class="profile-dropdown onhover-show-div">
          <li><a href=""><i data-feather="user"></i><span>Account </span></a></li>
          <li><a href=""><i data-feather="mail"></i><span>Inbox</span></a></li>
          <li><a href=""><i data-feather="file-text"></i><span>Taskboard</span></a></li>
          <li><a href=""><i data-feather="settings"></i><span>Settings</span></a></li>
          <li><a href="<?= Url::to(['site/logout']) ?>"><i data-feather="log-in"> </i><span>Log out</span></a></li>
        </ul>
      </li>
    </ul>
  </div>
  <script class="result-template" type="text/x-handlebars-template">
    <div class="ProfileCard u-cf">                        
              <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
              <div class="ProfileCard-details">
              <div class="ProfileCard-realName">{{name}}</div>
              </div>
              </div>
            </script>
  <script class="empty-template" type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
</div>