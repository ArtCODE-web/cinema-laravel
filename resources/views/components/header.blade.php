<header class="header-page">
    <div class="calc-container container">
        <div class="header-page-row">
            <div class="header-page-item flex-auto">
                <a class="logo" href="/">
                    <img src="{{ asset('img/logo.svg') }}" alt="logo">
                </a>

                <ul class="record-list">
                    <li class="record-list-item">
                        <div class="record-block">
                            <p class="record-title-text">Казахстан</p>
                            <p class="record-label-text">улица Тестовая 1</p>
                        </div>
                    </li>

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
                </ul>
            </div>

            <div class="header-page-item">
                <div class="call-header-block">
                    <ul class="socials-list hidden-xs">
                        <li class="socials-list-item">
                            <a href="#" target="_blank" class="btn btn-xs btn-square btn-other">
                                <span class="ico">{!! file_get_contents(public_path('img/ico-facebook.svg')) !!}</span>
                            </a>
                        </li>
                        <li class="socials-list-item">
                            <a href="#" target="_blank" class="btn btn-xs btn-square btn-other">
                                <span class="ico">{!! file_get_contents(public_path('img/ico-instagram.svg')) !!}</span>
                            </a>
                        </li>
                        <li class="socials-list-item">
                            <a href="#" target="_blank" class="btn btn-xs btn-square btn-other">
                                <span class="ico">{!! file_get_contents(public_path('img/ico-youtube.svg')) !!}</span>
                            </a>
                        </li>
                        <li class="socials-list-item">
                            <a href="#" target="_blank" class="btn btn-xs btn-square btn-other">
                                <span class="ico">{!! file_get_contents(public_path('img/ico-vk.svg')) !!}</span>
                            </a>
                        </li>
                    </ul>

                    <div class="group-controls">
                        <a href="#" class="btn btn-xs btn-primary hidden-sm">
                            <span class="info text-nowrap">Мне пришёл билет</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

