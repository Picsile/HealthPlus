<?php

use yii\bootstrap5\LinkPager;
use yii\bootstrap5\Html;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="application-index">

    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel" style="margin-bottom: 40px;">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="2000">
                <img src="/img/2.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="/img/3.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="/img/1.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="/img/2.jpg" class="d-block w-100" alt="...">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <h3><?= Html::encode($this->title) ?></h3>
        <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-accent btn-success']) ?>
    </div>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'pager' => ['class' => LinkPager::class,],
        'itemOptions' => ['class' => 'item'],
        'itemView' => 'item',
    ]) ?>

</div>