<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

?>

<style>
    .detail-view th {
        padding-left: 18px !important;
        width: 33%;
    }
</style>
<div class="application card my-3">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5>Заявка №<?= $model->id ?></h5>
        <?= Html::a('Просмотр >', ['view', 'id' => $model->id], ['class' => 'btn btn-second btn-outline-primary']) ?>
    </div>
    <div class="card-body p-0">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                [
                    'attribute' => 'user_id',
                    'visible' => (bool) Yii::$app->user->identity?->isAdmin,
                    'value' => $model->user->full_name,
                ],
                [
                    'attribute' => 'service_type_id',
                    'value' => $model->serviceType->title,
                ],
                [
                    'attribute' => 'date',
                    'value' => Yii::$app->formatter->asDatetime($model->date, 'php: d.m.Y'),
                ],
                [
                    'attribute' => 'pay_type_id',
                    'value' => $model->payType->title,
                ],
                [
                    'attribute' => 'status_id',
                    'value' => $model->status->title,
                ],
                [
                    'attribute' => 'created_at',
                    'value' => Yii::$app->formatter->asDatetime($model->created_at, 'php: d.m.Y H:i:s'),
                ],
                [
                    'label' => 'Отзыв',
                    'visible' => (bool) $model->feedback,
                    'value' => $model->feedback?->comment,
                ],
            ],
        ]) ?>

        <div class="d-flex flex-wrap gap-1 pt-0 p-3">
            <?= $model->status->alias == 'New' ? Html::a('Подтверждена', ['change-status', 'id' => $model->id, 'alias' => 'Success'], ['class' => 'btn btn-second btn-outline-primary', 'data-method' => 'post']) : '' ?>
            <?= $model->status->alias == 'Success' ? Html::a('Подтверждена', ['change-status', 'id' => $model->id, 'alias' => 'Ready'], ['class' => 'btn btn-second btn-outline-primary', 'data-method' => 'post']) : '' ?>
            <?= $model->status->alias == 'Ready' ? Html::a('Подтверждена', ['change-status', 'id' => $model->id, 'alias' => 'Finish'], ['class' => 'btn btn-second btn-outline-primary', 'data-method' => 'post']) : '' ?>
        </div>
    </div>
</div>