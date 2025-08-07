<?php
/** @var yii\web\View $this */

$this->title = 'New User';

echo $this->render('_form', [
    'model' => $model,
    'departments' => $departments,
])

?>

