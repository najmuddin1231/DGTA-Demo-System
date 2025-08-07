<?php

use yii\helpers\Html;
?>
<style>
    /* remove any built-in top padding */
    .error-wrapper.maintenance-bg {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }

    /* pull the icons up by 80px */
    .maintenance-icons {
        margin-top: -170px !important;
        /* or use translateY if you prefer: */
        /* transform: translateY(-80px); */
    }
</style>

<div class="page-wrapper" style="padding-top: 1rem;">
    <div class="error-wrapper">
        <div class="container">
            <ul class="maintenance-icons">
                <li><?= Html::tag('i', '', ['class' => 'fa fa-cog']) ?></li>
                <li><?= Html::tag('i', '', ['class' => 'fa fa-cog']) ?></li>
                <li><?= Html::tag('i', '', ['class' => 'fa fa-cog']) ?></li>
            </ul>
            <div class="maintenance-heading">
                <h2 class="headline" style="font-size:3rem; letter-spacing:0.1em;">
                    UNDER CONSTRUCTION: AAMR MODULE
                </h2>
            </div>
            <h4 class="sub-content">
                This module is currently under development<br>
                Will be added in next phase<br>
            </h4>
            <div>
                <?= Html::a('BACK TO DASHBOARD', ['site/index'], [
                    'class' => 'btn btn-primary-gradien btn-lg text-light'
                ]) ?>
            </div>
        </div>
    </div>
</div>