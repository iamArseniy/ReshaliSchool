<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин курсов</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/store.css">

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
<section class="store">
    <div class="store-info">
        <div class="store-info-image"></div>
        <div class="store-info-text">
            <p>
                Добро пожаловать в магазин курсов! 🎓<br>
                Здесь вас ждут полезные знания, практические навыки и вдохновляющее обучение от экспертов.
            </p>
        </div>
    </div>

    <div class="store-catalogue">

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

            <div class="course-price">
                <p>Бесценно</p>
            </div>
            <form method="post" action="/store">
                <input type="hidden" name="course_id" value="<?= $course->getId() ?>">
                <button type="submit" class="course-buy">Купить</button>
            </form>
            <?php if ($store_message and $store_message['course_id'] == $course->getId()): ?>
            <div class="store-message <?php if ($store_message['text'] == 'Вы уже приобрели этот курс!'): ?>error<?php else: ?>success<?php endif; ?>">
                <?= $store_message['text'] ?>
            </div>
            <?php endif; ?>


        </div>
        <?php endforeach; ?>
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







