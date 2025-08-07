<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'theme/assets/css/font-awesome.css',
        'theme/assets/css/vendors/icofont.css',
        'theme/assets/css/vendors/themify.css',
        'theme/assets/css/vendors/flag-icon.css',
        'theme/assets/css/vendors/feather-icon.css',
        'theme/assets/css/vendors/slick.css',
        'theme/assets/css/vendors/slick-theme.css',
        'theme/assets/css/vendors/scrollbar.css',
        'theme/assets/css/vendors/animate.css',
        'theme/assets/css/vendors/datatables.css',
        'theme/assets/css/vendors/date-range-picker/flatpickr.min.css',
        'theme/assets/css/vendors/bootstrap.css',
        'theme/assets/css/style.css',
        'theme/assets/css/color-1.css',
        'theme/assets/css/responsive.css',
        'css/calendar.css',  
    ];
    public $js = [
        'theme/assets/js/jquery.min.js',
        'theme/assets/js/bootstrap/bootstrap.bundle.min.js',
        'theme/assets/js/icons/feather-icon/feather.min.js',
        'theme/assets/js/icons/feather-icon/feather-icon.js',
        'theme/assets/js/scrollbar/simplebar.js',
        'theme/assets/js/scrollbar/custom.js',
        'theme/assets/js/config.js',
        'theme/assets/js/sidebar-menu.js',
        'theme/assets/js/sidebar-pin.js',
        'theme/assets/js/slick/slick.min.js',
        'theme/assets/js/slick/slick.js',
        'theme/assets/js/header-slick.js',
        'theme/assets/js/chart/apex-chart/apex-chart.js',
        'theme/assets/js/chart/apex-chart/moment.min.js',
        'theme/assets/js/notify/bootstrap-notify.min.js',
        'theme/assets/js/dashboard/default.js',
        'theme/assets/js/notify/index.js',
        'theme/assets/js/datatable/datatables/jquery.dataTables.min.js',
        'theme/assets/js/datatable/datatables/datatable.custom.js',
        'theme/assets/js/datatable/datatables/datatable.custom1.js',
        'theme/assets/js/datepicker/date-range-picker/moment.min.js',
        'theme/assets/js/datepicker/date-range-picker/datepicker-range-custom.js',
        'theme/assets/js/typeahead/handlebars.js',
        'theme/assets/js/typeahead/typeahead.bundle.js',
        'theme/assets/js/typeahead/typeahead.custom.js',
        'theme/assets/js/typeahead-search/handlebars.js',
        'theme/assets/js/typeahead-search/typeahead-custom.js',
        'theme/assets/js/height-equal.js',
        'theme/assets/js/animation/wow/wow.min.js',
        'theme/assets/js/script.js',
        'theme/assets/js/script1.js',
        'theme/assets/js/flat-pickr/flatpickr.js',
        'theme/assets/js/flat-pickr/custom-flatpickr.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}