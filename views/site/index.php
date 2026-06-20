<?php

/** @var yii\web\View $this */

$this->title = 'Главная';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Здоровье.Плюс!</h1>

        <p class="lead">Сделай свою улыбку ещё прекраснее</p>
    </div>

    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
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

    <div class="body-content" style="margin-top: 60px; margin-bottom: 90px">

        <div class="row">
            <div class="col-lg-4 mb-3 text-center">
                <img src="/img/4.jpg" class="d-block w-100 home-img mx-auto" alt="...">

                <h2 class="fs-3">Лучшие специалисты</h2>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <img src="/img/6.jpg" class="d-block w-100 home-img mx-auto" alt="...">

                <h2 class="fs-3">Качественное лечение</h2>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <img src="/img/5.jpg" class="d-block w-100 home-img mx-auto" alt="...">

                <h2 class="fs-3">Круглосуточная работа</h2>
            </div>
        </div>

    </div>
</div>