<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Страница создания вопроса</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/createquestion.css">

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
    

<div class="container">
    <div class="form-container">
        <form action="/createQuestion" method="POST">
            <h2>Создание вопроса</h2>

            <label for="question">Вопрос:</label>
            <input type="text" id="question" name="question" required>

            <label for="solution">Решение:</label>
            <input type="text" id="solution" name="solution">

            <label for="answer">Ответ:</label>
            <input type="text" id="answer" name="answer" required>

            <button type="submit">Добавить вопрос</button>
        </form>
    </div>

    <div class="questions-container">
        <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <h3 class="questions-title">Список вопросов</h3>

        <div class="questions-grid">
            <?php if ($questions): ?>
            <?php foreach ($questions as $question): ?>
            <div class="question-item">
                <h4><?= $question->getQuestion() ?></h4>
                <?php if ($question->getSolution()): ?>
                <p><strong>Решение:</strong> <?= $question->getSolution() ?></p>
                <?php endif; ?>
                <p><strong>Ответ:</strong> <?= $question->getAnswer() ?></p>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p class="empty-message">Нет созданных вопросов</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>






