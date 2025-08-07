<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
?>



<!-- login page start-->
<div class="container-fluid p-0">
  <div class="row m-0">
    <div class="col-12 p-0">    
      <div class="login-card login-dark">
        <div>
          <div>
            <a class="logo" href="index.html">
              <img class="img-fluid for-light" src="<?= Url::to('@web/images/dgta-logo.png') ?>" style="width: 40%; height: auto;">
            </a>
          </div>
          <div class="login-main"> 
            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'action' => ['site/login'], // This is your login action in the controller
                'options' => ['class' => 'theme-form']
            ]); ?>

            <h4>Pangkalan Data DGTA</h4>
            <p>Sign in to start your session</p>

            <?= $form->field($model, 'username')
                ->textInput(['placeholder' => 'user', 'class' => 'form-control'])
                ->label('username') ?>

            <?= $form->field($model, 'password')
                ->passwordInput(['placeholder' => '*********', 'class' => 'form-control'])
                ->label('Password') ?>

            <div class="form-group mb-0">
              <div class="text-end mt-3">
                <?= Html::submitButton('Sign in', ['class' => 'btn btn-primary btn-block w-100']) ?>
              </div>
            </div>

            <?php ActiveForm::end(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- login page end-->
