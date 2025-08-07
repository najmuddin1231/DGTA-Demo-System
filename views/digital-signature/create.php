<?php
/** @var yii\web\View $this */

$this->title = 'New Signature';


echo $this->render('_form', [
    'model' => $model,
    'userList'=> $userList
])

?>