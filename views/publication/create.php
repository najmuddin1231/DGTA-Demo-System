<?php
/** @var yii\web\View $this */

$this->title = 'New Manual / Form';

echo $this->render('_form', [
    'model' => $model,
    'departmentList' => $departmentList,
    'typeList' => $typeList
])

?>

