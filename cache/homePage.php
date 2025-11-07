<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Решалы - Онлайн-школа</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/homepage.css">
<script src="/js/carousel.js"></script>

</head>
<body>

<header>
    <h1>Решалы</h1>
    <nav>
        <a href="/home">Главная</a>
        <a href="/store">Все курсы</a>
        <a href="/library">Мои курсы</a>

        <?php if ($client and $client->getRole() == 'admin'): ?>
        <div class="admin-dropdown">
            <button class="admin-button" onclick="toggleAdminMenu()">Админ</button>
            <div id="adminMenu" class="admin-menu">
                <a href="/createCourse">Создать курс</a>
                <a href="/createLesson">Создать урок</a>
                <a href="/createQuestion">Создать вопрос</a>
            </div>
        </div>
        <?php endif; ?>

        <a href="/about">О нас</a>
        <?php if ($client): ?>
        <a class="helloClient" href="/clientpage">Привет, <?= $client->getFirstName() ?>!</a>
        <a href="/logout">Выйти</a>
        <?php else: ?>
        <a href="/login">Войти</a>
        <a href="/registration">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    

<section class="hero">
    <h2>Добро пожаловать в онлайн-школу "Решалы"</h2>
    <p>Помогаем ученикам достигать высоких результатов в учебе и карьере!</p>
    <a href="/store" class="btn">Записаться</a>
</section>

<section class="section">
    <h2>Наши результаты</h2>
    <div class="results">
        <div class="result-card">
            <h3>98%</h3>
            <p>Наших учеников успешно сдают экзамены</p>
        </div>
        <div class="result-card">
            <h3>10 000+</h3>
            <p>Довольных студентов по всему миру</p>
        </div>
        <div class="result-card">
            <h3>+50%</h3>
            <p>Средний рост успеваемости учеников</p>
        </div>
    </div>
</section>

<section class="section">
    <h2>Наша школа в фото</h2>
    <div class="carousel">
        <button class="carousel-btn prev" aria-label="Предыдущий слайд">‹</button>
        <div class="carousel-track">
            <div class="carousel-slide" data-index="0">
                <img src="img/carousel/photo1.jpg" alt="Ученики на занятии">
            </div>
            <div class="carousel-slide" data-index="1">
                <img src="img/carousel/photo2.jpg" alt="Преподаватель объясняет материал">
            </div>
            <div class="carousel-slide" data-index="2">
                <img src="img/carousel/photo3.jpg" alt="Выпускники">
            </div>
            <div class="carousel-slide" data-index="3">
                <img src="img/carousel/photo4.jpg" alt="Онлайн-урок">
            </div>
        </div>
        <button class="carousel-btn next" aria-label="Следующий слайд">›</button>
        <div class="carousel-nav">
            <button class="carousel-indicator" data-index="0"></button>
            <button class="carousel-indicator" data-index="1"></button>
            <button class="carousel-indicator" data-index="2"></button>
            <button class="carousel-indicator" data-index="3"></button>
        </div>
    </div>
</section>

<section class="section">
    <h2>Отзывы учеников</h2>
    <div class="reviews">
        <div class="review-card">
            <img src="img/people/32.jpg" alt="Фото Александра">
            <p><strong>Александр</strong></p>
            <p>"Спасибо 'Решалы' за крутые курсы! Экзамен сдал на 90 баллов!"</p>
        </div>
        <div class="review-card">
            <img src="img/people/44.jpg" alt="Фото Марины">
            <p><strong>Марина</strong></p>
            <p>"Очень доступно объясняют, теперь математика - мой любимый предмет!"</p>
        </div>
        <div class="review-card">
            <img src="img/people/33.jpg" alt="Фото Дмитрия">
            <p><strong>Дмитрий</strong></p>
            <p>"Обучение на высоте, помогли подготовиться к поступлению!"</p>
        </div>
    </div>
</section>


</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>







