<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин курсов</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/library.css">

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
    
<?php if ($client): ?>
<section class="library">
    <div class="library-info">
        <div class="library-info-image"></div>
        <div class="library-info-text">
            <p>
                Ваши курсы 📚<br>
                Здесь доступен список приобретенных вами курсов.
            </p>
        </div>
    </div>
    <div class="library-catalogue">
        <?php if (count($courses)===0): ?>
        <p>Вы еще не добавили курсы</p>
        <a href="/store">Перейти в магазин курсов</a>
        <?php else: ?>
            <?php foreach ($courses as $course): ?>
            <div class="course_<?= $course->getId() ?>">

                <div class="course-title">
                    <p><?= $course->getCourseName() ?></p>
                </div>
                <div class="course-description">
                    <p><?= $course->getDescription() ?></p>
                </div>
                <div class="subject">
                    <div class="subject-icon">
                        <?= $course->getSubjectImage() ?>
                    </div>
                    <p><?= $course->getSubjectName() ?></p>
                </div>
                <a href="/library/<?= $course->getId() ?>">
                    Перейти к курсу
                </a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php else: ?>
<div class="notautorized">
    <p>Авторизируйтесь, чтобы продолжить</p>
    <a href="/login">Войти</a>
</div>
<?php endif; ?>


</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>






