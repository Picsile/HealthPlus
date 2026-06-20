<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\Application $model */

$this->title = 'Создание заявки';
$this->params['breadcrumbs'][] = ['label' => 'Мои заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="application-create">

    <div class="row">
        <div class="col-lg-6">

            <div class="d-flex w-100 border rounded-5 overflow-hidden shadow-md">
                <div class="p-5 w-100" style="background-color: white;">

                    <h3 class="mb-3"><?= Html::encode($this->title) ?></h3>

                    <?= $this->render('_form', [
                        'model' => $model,
                    ]) ?>

                </div>
            </div>
        </div>
    </div>