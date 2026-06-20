<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Application $model */

$this->title = 'Заявка №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Мои заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<style>
    .detail-view th {
        padding-left: 18px !important;
        width: 33%;
    }
</style>

<div class="application-view">

    <div class="d-flex gap-3 align-items-center mb-3">
        <?= Html::a('< Назад', ['index'], ['class' => 'btn btn-accent btn-primary']) ?>
        <h3><?= Html::encode($this->title) ?></h3>
    </div>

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

    <div class="d-flex flex-wrap gap-1 pt-0">
        <?= $model->status->alias == 'New' ? Html::a('Подтверждена', ['change-status', 'id' => $model->id, 'alias' => 'Success'], ['class' => 'btn btn-second btn-outline-primary', 'data-method' => 'post']) : '' ?>
        <?= $model->status->alias == 'Success' ? Html::a('Приём состоялся', ['change-status', 'id' => $model->id, 'alias' => 'Ready'], ['class' => 'btn btn-second btn-outline-warning', 'data-method' => 'post']) : '' ?>
        <?= $model->status->alias == 'Ready' ? Html::a('Завершина', ['change-status', 'id' => $model->id, 'alias' => 'Finish'], ['class' => 'btn btn-second btn-outline-success', 'data-method' => 'post']) : '' ?>
    </div>

</div>