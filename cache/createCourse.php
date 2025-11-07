<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Страница создания курса</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/createcourse.css">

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
    <form action="/createCourse" method="POST">
      <h2>Создание Курса</h2>

      <label for="course_name">Название:</label>
      <input type="text" id="course_name" name="course_name" required>

      <label for="description">Описание курса:</label>
      <textarea id="description" name="description" rows="3" required></textarea>

      <label for="subject_id">Выберите предмет:</label>
      <select id="subject_id" name="subject_id" required>
        <?php foreach ($subjects as $subject): ?>
        <option value="<?= $subject->getId() ?>"><?= $subject->getSubjectName() ?></option>
        <?php endforeach; ?>
      </select>

      <button type="submit">Добавить курс</button>
    </form>
  </div>

  <div class="courses-grid">
    <div class="courses-header">
      <h3>Существующие курсы</h3>
      <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
      <?php endif; ?>
    </div>

    <?php if ($courses): ?>
    <?php foreach ($courses as $course): ?>
    <div class="course-item">
      <div class="course-icon-container">
        <?php if ($course->getSubjectImage()): ?>
        <div class="course-icon">
          <?= $course->getSubjectImage() ?>
        </div><?php else: ?>
        <?php endif; ?>
      </div>

      <div class="course-content">
        <h3><?= $course->getCourseName() ?></h3>
        <p><?= $course->getDescription() ?></p>

        <div class="course-meta">
          <strong>Предмет:</strong> <?= $course->getSubjectName() ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="empty-message">
      Нет созданных курсов
    </div>
    <?php endif; ?>
  </div>
</div>

</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>





