<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="./img/favicon.ico" />
    <title>Комек</title>
    @vite(['resources/css/app.css'])
</head>

<body>
    <main>
        <div class="container content">
            <img class="content__hero" src="./img/hero.png" alt="Перша картинка" />
            <div class="content__nav">
                <a class="content__nav-logo" href="#">
                    <img src="./img/logo.svg" alt="Логотип" />
                </a>
                <div class="content__nav-contact">
                    <p>Казахстан</p>
                    <span>улица Тестовая 1</span>
                </div>
                <div class="content__nav-contact">
                    <a href="tel:77750000001">+7 (775) 000 00 01</a>
                    <span>Касса</span>
                </div>
                <div class="content__nav-right">
                    <ul class="content__nav-social">
                        <li class="content__nav-social--item">
                            <img src="./img/facebook.svg" alt="" />
                        </li>
                        <li class="content__nav-social--item">
                            <img src="./img/instagram.svg" alt="" />
                        </li>
                        <li class="content__nav-social--item">
                            <img src="./img/youtube.svg" alt="" />
                        </li>
                        <li class="content__nav-social--item">
                            <img src="./img/vk.svg" alt="" />
                        </li>
                    </ul>
                    <button class="content__nav-btn">Мне пришёл билет</button>
                </div>
            </div>

            <div class="content__body">
                <div class="content__body-top">
                    <a class="content__body-link active" href="#">Афиша</a>
                    <a class="content__body-link" href="#">Сеансы</a>
                    <a class="content__body-link" href="#">Кинотеатр</a>
                    <a class="content__body-link" href="#">Контакты</a>
                    <div class="content__body-btns">
                        <a class="content__body-btn" href="#">Войти</a>
                        <a class="content__body-btn" href="#">Написать отзыв</a>
                    </div>
                </div>
                <ul class="content__body-filter">
                    <li class="content__body-day active"><a href="#">Сегодня</a></li>
                    <li class="content__body-day"><a href="#">Завтра</a></li>
                    <li class="content__body-day">
                        <a href="#">Воскресенье, 10 сент.</a>
                    </li>
                    <li class="content__body-day">
                        <a href="#">Понедельник, 11 сент.</a>
                    </li>
                    <li class="content__body-day">
                        <a href="#">Вторник, 12 сент.</a>
                    </li>
                    <li class="content__body-day"><a href="#">Среда, 13 сент.</a></li>
                </ul>
                <ul class="content__body-list">
                    <li class="content__body-film">
                        <img class="content__body-film--img" src="./img/film-1.png" alt="" />
                        <h4 class="content__body-film--title">Праздники</h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">комедия</li>
                        </ul>
                        <div class="content__body-film--dates">
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">15:35</p>
                                    <div class="bottom"><span>2D</span><span>1233 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">17:40</p>
                                    <div class="bottom"><span>2D</span><span>3080 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">19:15</p>
                                    <div class="bottom"><span>2D</span><span>1700 ₸</span></div>
                                </a>
                                <p>Зал 4</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">21:05</p>
                                    <div class="bottom"><span>2D</span><span>1700 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">21:40</p>
                                    <div class="bottom"><span>2D</span><span>4030 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">22:45</p>
                                    <div class="bottom"><span>2D</span><span>1700 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                        </div>
                    </li>
                    <li class="content__body-film">
                        <img class="content__body-film--img" src="./img/film-2.png" alt="" />
                        <h4 class="content__body-film--title">Мег 2: Бездна</h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">экшен</li>
                            <li class="content__body-film--tag">триллер</li>
                        </ul>
                        <div class="content__body-film--dates">
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">15:35</p>
                                    <div class="bottom"><span>2D</span><span>1233 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">17:40</p>
                                    <div class="bottom"><span>2D</span><span>3080 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">19:15</p>
                                    <div class="bottom"><span>2D</span><span>1700 ₸</span></div>
                                </a>
                                <p>Зал 4</p>
                            </div>
                        </div>
                    </li>
                    <li class="content__body-film">
                        <img class="content__body-film--img" src="./img/film-3.png" alt="" />
                        <h4 class="content__body-film--title">Заложники</h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">экшен</li>
                            <li class="content__body-film--tag">триллер</li>
                        </ul>
                        <div class="content__body-film--dates">
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">15:35</p>
                                    <div class="bottom"><span>2D</span><span>1233 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">17:40</p>
                                    <div class="bottom"><span>2D</span><span>3080 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                        </div>
                    </li>
                    <li class="content__body-film">
                        <img class="content__body-film--img" src="./img/film-4.png" alt="" />
                        <h4 class="content__body-film--title">
                            Леди Баг и Супер-Кот: Пробуждение силы
                        </h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">фентези</li>
                            <li class="content__body-film--tag">боевик</li>
                            <li class="content__body-film--tag">мелодрама</li>
                            <li class="content__body-film--tag">мультфильм</li>
                            <li class="content__body-film--tag">комедия</li>
                        </ul>
                        <div class="content__body-film--dates">
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">15:35</p>
                                    <div class="bottom"><span>2D</span><span>1233 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">17:40</p>
                                    <div class="bottom"><span>2D</span><span>3080 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                        </div>
                    </li>
                    <li class="content__body-film">
                        <div class="content__body-film--mark">ПРЕМЬЕРА</div>
                        <div class="content__body-film--stub">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45"
                                viewBox="0 0 45 45" fill="none">
                                <path
                                    d="M35.625 3.75H9.375C7.88316 3.75 6.45242 4.34263 5.39752 5.39752C4.34263 6.45242 3.75 7.88316 3.75 9.375V35.625C3.75 37.1168 4.34263 38.5476 5.39752 39.6025C6.45242 40.6574 7.88316 41.25 9.375 41.25H35.625C35.9334 41.2457 36.2408 41.2143 36.5438 41.1562L37.1063 41.025H37.2375H37.3312L38.025 40.7625L38.2687 40.6312C38.4562 40.5187 38.6625 40.425 38.85 40.2938C39.1004 40.1095 39.3384 39.9091 39.5625 39.6937L39.6937 39.525C39.8778 39.3385 40.0471 39.1378 40.2 38.925L40.3688 38.6812C40.4997 38.4725 40.6126 38.253 40.7062 38.025C40.7577 37.935 40.8016 37.841 40.8375 37.7437C40.9313 37.5187 40.9875 37.275 41.0625 37.0312V36.75C41.1688 36.3836 41.2317 36.006 41.25 35.625V9.375C41.25 7.88316 40.6574 6.45242 39.6025 5.39752C38.5476 4.34263 37.1168 3.75 35.625 3.75ZM9.375 37.5C8.87772 37.5 8.40081 37.3025 8.04918 36.9508C7.69754 36.5992 7.5 36.1223 7.5 35.625V27.5437L13.6687 21.3563C13.8431 21.1805 14.0504 21.041 14.2789 20.9458C14.5074 20.8506 14.7525 20.8016 15 20.8016C15.2475 20.8016 15.4926 20.8506 15.7211 20.9458C15.9496 21.041 16.1569 21.1805 16.3313 21.3563L32.4562 37.5H9.375ZM37.5 35.625C37.4982 35.8562 37.4537 36.085 37.3688 36.3C37.3259 36.3914 37.2757 36.4792 37.2188 36.5625C37.1686 36.6419 37.1122 36.7171 37.05 36.7875L27.0187 26.7563L28.6688 25.1063C28.8431 24.9305 29.0504 24.791 29.2789 24.6958C29.5074 24.6006 29.7525 24.5516 30 24.5516C30.2475 24.5516 30.4926 24.6006 30.7211 24.6958C30.9496 24.791 31.1569 24.9305 31.3312 25.1063L37.5 31.2938V35.625ZM37.5 25.9875L33.975 22.5C32.902 21.4819 31.4792 20.9143 30 20.9143C28.5208 20.9143 27.098 21.4819 26.025 22.5L24.375 24.15L18.975 18.75C17.902 17.7319 16.4792 17.1643 15 17.1643C13.5208 17.1643 12.098 17.7319 11.025 18.75L7.5 22.2375V9.375C7.5 8.87772 7.69754 8.40081 8.04918 8.04918C8.40081 7.69754 8.87772 7.5 9.375 7.5H35.625C36.1223 7.5 36.5992 7.69754 36.9508 8.04918C37.3025 8.40081 37.5 8.87772 37.5 9.375V25.9875Z"
                                    fill="#A0AEB7" />
                            </svg>
                        </div>
                        <h4 class="content__body-film--title">Когда не загрузилась афиша</h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">комедия</li>
                        </ul>
                        <div class="content__body-film--dates">
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">15:35</p>
                                    <div class="bottom"><span>2D</span><span>1233 ₸</span></div>
                                </a>
                                <p>Зал 3</p>
                            </div>
                            <div class="content__body-film--date">
                                <a href="#">
                                    <p class="top">17:40</p>
                                    <div class="bottom"><span>2D</span><span>3080 ₸</span></div>
                                </a>
                                <p>Зал 6 VIP</p>
                            </div>
                        </div>
                    </li>
                    <li class="content__body-film">
                        <div class="content__body-film--mark">ПРЕМЬЕРА</div>
                        <img class="content__body-film--img" src="./img/film-5.png" alt="" />
                        <h4 class="content__body-film--title">
                            Руслан и Людмила. Больше, чем сказка
                        </h4>
                        <ul class="content__body-film--tags">
                            <li class="content__body-film--tag">анимационое приключение</li>
                        </ul>
                        <a class="content__body-film--btn" href="#">Сеансы на Завтра</a>
                    </li>
                </ul>
            </div>

            <div class="content__nav">
                <a class="content__nav-logo" href="#">
                    <img src="./img/logo.svg" alt="Логотип" />
                </a>
                <div class="content__nav-contact">
                    <p>admin@example.com<br />ticket@example.com</p>
                    <span>улица Тестовая 1</span>
                </div>
                <div class="content__nav-contact">
                    <a href="tel:77750000001">+7 (775) 000 00 01</a>
                    <span>Касса</span>
                </div>
                <div class="content__nav-contact">
                    <p>08:00 - 22:00 с пн.-пт.</p>
                    <span>График работы</span>
                </div>
            </div>
        </div>
    </main>
    @include('partials.footer')
</body>

</html>
