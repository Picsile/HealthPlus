<?php

use app\models\PayType;
use app\models\ServiceType;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Application $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="application-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'service_type_id')->dropDownList(ServiceType::getServiceTypes(), ['prompt' => 'Выберите наименование обследования или консультации']) ?>

    <?= $form->field($model, 'date')->textInput(['type' => 'date']) ?>

    <?= $form->field($model, 'pay_type_id')->dropDownList(PayType::getPayTypes(), ['prompt' => 'Выберите удобный способ оплаты']) ?>

    <div class="form-group mt-4">
        <?= Html::submitButton('Отправить', ['class' => 'btn w-100 btn-accent py-2 btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>