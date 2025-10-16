@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')

    <div class="tabs fix-tab-scroll">
        <div class="tabs-header hide-scroll">

            <div class="calc-container container fix-tab-container">
                <div class="tabs-options-group hide-scroll">
                    <div class="tabs-options-group-wrpr">
                        <ul class="tabs-navigation hide-scroll">
                            <li class="tabs-nav-item">
                                <a href="#tab-poster" data-tab-link class="btn btn-xs btn-tab active-tab">
                                    <span class="info">Афиша</span>
                                </a>
                            </li>
                            <li class="tabs-nav-item">
                                <a href="#tab-sessions" data-tab-link class="btn btn-tab btn-xs">
                                    <span class="info">Сеансы</span>
                                </a>
                            </li>
                            <li class="tabs-nav-item">
                                <a href="#tab-cinema" data-tab-link class="btn btn-tab btn-xs">
                                    <span class="info">Кинотеатр</span>
                                </a>
                            </li>
                            <li class="tabs-nav-item">
                                <a href="#tab-contacts" data-tab-link class="btn btn-tab btn-xs">
                                    <span class="info">Контакты</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tabs-options-group-calls">
                            <div class="tabs-options-group-calls-header">
                                <button type="button" class="btn btn-square btn-sm 
                                    btn-toggle-calls-menu btn-call-toggle-js">
                                    <span class="ico ico-hide">
                                        {!! file_get_contents(public_path('img/ico-burger.svg')) !!}
                                    </span>
                                    <span class="ico ico-show">
                                        {!! file_get_contents(public_path('img/ico-close.svg')) !!}
                                    </span>
                                </button>
                            </div>
                            <div class="tabs-options-group-calls-body">
                                <div class="tabs-options-group-calls-body--calls-list">
                                    <a href="#" class="btn btn-xs btn-primary-2">
                                        <span class="info text-nowrap">Войти</span>
                                    </a>
                                    <a href="#" class="btn btn-xs btn-primary-2">
                                        <span class="info text-nowrap">Написать отзыв</span>
                                    </a>
                                    <a href="#" class="btn btn-xs btn-primary-2 d-flex-sm">
                                        <span class="info text-nowrap">Мне пришёл билет</span>
                                    </a>

                                    <ul class="socials-list d-flex-xs">
                                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other-2"><span
                                                    class="ico">{!! file_get_contents(public_path('img/ico-facebook.svg')) !!}</span></a>
                                        </li>
                                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other-2"><span
                                                    class="ico">{!! file_get_contents(public_path('img/ico-instagram.svg')) !!}</span></a>
                                        </li>
                                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other-2"><span
                                                    class="ico">{!! file_get_contents(public_path('img/ico-youtube.svg')) !!}</span></a>
                                        </li>
                                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other-2"><span
                                                    class="ico">{!! file_get_contents(public_path('img/ico-vk.svg')) !!}</span></a>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tabs-body">
            <div class="tab-content active-tab" data-id="tab-poster">
                <div class="filter-group-controls">
                    <div class="calc-container container">
                        <div class="swiper-auto-dates">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" checked id="Today">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Сегодня</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" id="Tomorrow">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Завтра</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" id="Sunday, September 10">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Воскресенье, 10 сент.</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" id="Monday, September 11">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Понедельник, 11 сент.</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" id="Tuesday, September 12">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Вторник, 12 сент.</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="swiper-slide">
                                    <label class="pick-control">
                                        <input type="radio" hidden name="date-show" id="Wednesday, September 13">
                                        <div class="pick-control-btn btn btn-xs">
                                            <span class="info text-nowrap">Среда, 13 сент.</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="calc-container container">
                    <div class="movies-list">
                        <div class="row" style="--bs-gutter-x: 23px;--bs-gutter-y: 23px;">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="movie-card">
                                    <div class="movie-card-header">
                                        <div class="movie-pills-abs-wrpr justify-content-end">
                                            <div class="pill-custom pill--primary pill--sm">ПРЕМЬЕРА</div>
                                        </div>
                                        <a href="#" class="movie-card-poster"><img
                                                src="{{ asset('img/poster-movie-1.svg') }}"></a>
                                    </div>
                                    <div class="movie-card-body">
                                        <div class="movie-heading-block">
                                            <a href="#" class="heading movie-title">Мег 2: Бездна</a>
                                            <ul class="custom-pills-list">
                                                <li><a href="#" class="pill-custom pill--light pill--xs">экшен</a></li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">триллер</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="show-schedule-list">
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">15:35</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">4030 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 6 VIP</small>
                                            </div>
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">17:40</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">3080 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 2 Auro</small>
                                            </div>
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">19:15</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">1700 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 4</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="movie-card">
                                    <div class="movie-card-header">
                                        <div class="movie-pills-abs-wrpr justify-content-end">
                                            <div class="pill-custom pill--primary pill--sm">ПРЕМЬЕРА</div>
                                        </div>
                                        <a href="#" class="movie-card-poster"></a>
                                    </div>
                                    <div class="movie-card-body">
                                        <div class="movie-heading-block">
                                            <a href="#" class="heading movie-title">Заложники</a>
                                            <ul class="custom-pills-list">
                                                <li><a href="#" class="pill-custom pill--light pill--xs">экшен</a></li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">триллер</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="show-schedule-list">
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">16:10</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">4030 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 1</small>
                                            </div>
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">21:30</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">3080 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 1</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="movie-card">
                                    <div class="movie-card-header">
                                        <div class="movie-pills-abs-wrpr justify-content-end">
                                            <div class="pill-custom pill--primary pill--sm">ПРЕМЬЕРА</div>
                                        </div>
                                        <a href="#" class="movie-card-poster"><img
                                                src="{{ asset('img/poster-movie-3.svg') }}"></a>
                                    </div>
                                    <div class="movie-card-body">
                                        <div class="movie-heading-block">
                                            <a href="#" class="heading movie-title">Леди Баг и Супер-Кот:
                                                Пробуждение силы</a>
                                            <ul class="custom-pills-list">
                                                <li><a href="#" class="pill-custom pill--light pill--xs">фентези</a>
                                                </li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">боевик</a></li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">мелодрама</a>
                                                </li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">мультфильм</a>
                                                </li>
                                                <li><a href="#" class="pill-custom pill--light pill--xs">комедия</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="show-schedule-list">
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">16:10</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">4030 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 1</small>
                                            </div>
                                            <div class="show-shedule-block-column">
                                                <div class="show-shedule-block">
                                                    <div class="show-shedule-time-wrpr">
                                                        <p class="show-shedule-time-val">21:30</p>
                                                    </div>
                                                    <div class="show-shedule-others-wrpr">
                                                        <p class="show-shedule-d-mode">2D</p>
                                                        <p class="show-shedule-price-for-session">3080 ₸</p>
                                                    </div>
                                                </div>
                                                <small class="show-shedule-holl-info">Зал 1</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="movie-card">
                                    <div class="movie-card-header">
                                        <div class="movie-pills-abs-wrpr justify-content-end">
                                            <div class="pill-custom pill--primary pill--sm">ПРЕМЬЕРА</div>
                                        </div>
                                        <a href="#" class="movie-card-poster"><img
                                                src="{{ asset('img/poster-movie-4.svg') }}"></a>
                                    </div>
                                    <div class="movie-card-body">
                                        <div class="movie-heading-block">
                                            <a href="#" class="heading movie-title">Руслан и Людмила. Больше,
                                                чем сказка</a>
                                            <ul class="custom-pills-list">
                                                <li><a href="#" class="pill-custom pill--light pill--xs">анимационое
                                                        приключение</a></li>
                                            </ul>
                                        </div>
                                        <div class="group-controls">
                                            <a href="#" class="btn btn-xs btn-primary-2 other-radius-2">
                                                <span class="info">Сеансы на Завтра</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="tab-content" data-id="tab-sessions"></div>
            <div class="tab-content" data-id="tab-cinema"></div>
            <div class="tab-content" data-id="tab-contacts"></div>
        </div>
    </div>
@endsection