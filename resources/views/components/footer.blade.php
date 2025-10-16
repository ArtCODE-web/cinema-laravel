<footer class="footer-columns">
    <div class="header-page">
        <div class="calc-container container">
            <div class="header-page-row">
                <div class="header-page-item flex-auto">
                    <ul class="record-list">
                        <li class="record-list-item align-items-center">
                            <div class="h-max">
                                <a class="logo" href="/">
                                    <img src="{{ asset('img/logo.svg') }}" alt="logo">
                                </a>
                            </div>
                        </li>

                        <li class="record-list-item">
                            <div class="record-block">
                                <ul class="list-mail-addresses">
                                    <li class="list-mail-item">
                                        <a href="mailto:admin@example.com" class="btn-link btn-mail w-full">
                                            <p class="record-title-text text-ellipse">admin@example.com</p>
                                        </a>
                                    </li>
                                    <li class="list-mail-item">
                                        <a href="mailto:ticket@example.com" class="btn-link btn-mail w-full">
                                            <p class="record-title-text text-ellipse">ticket@example.com</p>
                                        </a>
                                    </li>
                                </ul>
                                <p class="record-label-text">улица Тестовая 1</p>
                            </div>
                        </li>
                    </ul>

                    <ul class="record-list">
                        <li class="record-list-item">
                            <div class="record-block">
                                <div class="dropdown">
                                    <div class="dropdown-btn tippy-dropdown-btn" 
                                    data-tippy-theme='popup'
                                    data-tippy-content='
                                        <div class="popup-phone-list">
                                            <div class="popup-phone-item">
                                                <p class="phone-text-value">+7 (775) 000 00 01</p>
                                            </div>
                                        </div>
                                        '>
                                        <p class="record-title-text">+7 (775) 000 00 01</p>
                                        <span class="dropdown-btn--arrow-ico ico">
                                            {!! file_get_contents(public_path('img/ico-arrow.svg')) !!}
                                        </span>
                                    </div>
                                </div>
                                <p class="record-label-text">Касса</p>
                            </div>
                        </li>

                        <li class="record-list-item">
                            <div class="record-block">
                                <p class="record-title-text">08:00 - 22:00 с пн.-пт.</p>
                                <p class="record-label-text">График работы</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-page">
        <div class="footer-page-item">
            <div class="calc-container container">
                <div class="footer-page-columns">
                    <div class="footer-page-col">
                        <div class="footer-custom-grids">
                            <div class="footer-grid">
                                <nav class="footer-nav">
                                    <p class="footer-nav-title">Меню</p>
                                    <ul class="footer-nav-list">
                                        <li><a href="#" class="btn btn-link btn-footer-link"><span
                                                    class="info">Афиша</span></a></li>
                                        <li><a href="#" class="btn btn-link btn-footer-link"><span
                                                    class="info">Сеансы</span></a></li>
                                        <li><a href="#" class="btn btn-link btn-footer-link"><span
                                                    class="info">Пушкинская карта</span></a></li>
                                        <li><a href="#" class="btn btn-link btn-footer-link"><span
                                                    class="info">Кинотеатр</span></a></li>
                                        <li><a href="#" class="btn btn-link btn-footer-link"><span
                                                    class="info">Контакты</span></a></li>
                                    </ul>
                                </nav>
                            </div>

                            <div class="footer-grid">
                                <div class="footer-nav justify-content-between flex-auto">
                                    <div class="pay-methods-block">
                                        <p class="footer-nav-title">Способы оплаты:</p>
                                        <div class="pay-methods-list">
                                            <img src="{{ asset('img/ico-mastercard.svg') }}" alt="mastercard">
                                            <img src="{{ asset('img/ico-visa.svg') }}" alt="visa">
                                        </div>
                                    </div>
                                    <div class="flex flex-col">
                                        <p class="record-label-text">
                                            Все сеансы начинаются с рекламно-информационного блока.
                                        </p>
                                        <p class="record-label-text">
                                            Точную продолжительность сеансов можно уточнить в кинотеатре.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-page-item">
            <div class="calc-container container">
                <div class="footer-last-row">
                    <ul class="socials-list">
                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other"><span
                                    class="ico">{!! file_get_contents(public_path('img/ico-facebook.svg')) !!}</span></a>
                        </li>
                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other"><span
                                    class="ico">{!! file_get_contents(public_path('img/ico-instagram.svg')) !!}</span></a>
                        </li>
                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other"><span
                                    class="ico">{!! file_get_contents(public_path('img/ico-youtube.svg')) !!}</span></a>
                        </li>
                        <li><a href="#" target="_blank" class="btn btn-xs btn-square btn-other"><span
                                    class="ico">{!! file_get_contents(public_path('img/ico-vk.svg')) !!}</span></a></li>
                    </ul>
                    <p class="text-copyright">© {{ date('Y') }} Все права защищены</p>
                </div>
            </div>
        </div>
    </div>
</footer>