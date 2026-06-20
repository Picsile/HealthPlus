<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">

    <div class="row">
        <div class="col-lg-8">

            <div class="d-flex w-100 border rounded-5 overflow-hidden shadow-md">
                <div style="width: 500px;" class="position-relative overflow-hidden">
                    <img src="../../web/img/register.jpg" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="">
                </div>
                <div class="p-5 w-100" style="background-color: white;">
                    <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                    <h3 class="mb-3"><?= Html::encode($this->title) ?></h3>

                    <?= $form->field($model, 'full_name')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'login') ?>

                    <?= $form->field($model, 'password') ?>

                    <?= $form->field($model, 'phone')->widget(\yii\widgets\MaskedInput::class, [
                        'mask' => '+7(999)-999-99-99',
                    ]) ?>

                    <?= $form->field($model, 'email') ?>

                    <div class="form-group mt-4">
                        <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-accent w-100 py-2 btn-primary', 'name' => 'contact-button']) ?>
                    </div>

                    <div>
                        <span>Уже есть аккаунт?</span>
                        <?= Html::a('Войти', 'login') ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>