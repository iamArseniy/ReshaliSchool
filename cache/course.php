<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $course->getCourseName() ?></title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/course.css">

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
    
<div class="course-container">
  <h2><?= $course->getCourseName() ?></h2>
  <p class="description"><?= $course->getDescription() ?></p>

  <h3>Уроки</h3>

  <?php if ($lessons): ?>
  <ul class="lesson-list">
    <?php foreach ($lessons as $lesson): ?>
    <li>
      <a href="/library/<?= $course->getId() ?>/<?= $lesson->getId() ?>" class="lesson-link">
        <?= $lesson->getLessonName() ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?>
  <p class="no-lessons">Пока нет уроков в этом курсе.</p>
  <?php endif; ?>
</div>

</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>





