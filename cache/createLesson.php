<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создание урока</title>
    <link rel="stylesheet" href="/css/common.css">
    <script src="/js/admin.js"></script>
    
<link rel="stylesheet" href="/css/createLesson.css">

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
    
<div class="lesson-container">
  <div class="lesson-content">
    <h2>Создание урока</h2>

    <?php if ($message): ?>
    <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form action="/createLesson" method="POST" class="lesson-form">
      <div class="form-main-content">
        <div class="form-left-column">
          <div class="form-group">
            <label for="lesson_name">Название урока:</label>
            <input type="text" name="lesson_name" id="lesson_name" placeholder="Введите название урока" required>
          </div>

          <div class="form-group">
            <label for="course_id">Выберите курс:</label>
            <select id="course_id" name="course_id" required>
              <?php foreach ($courses as $course): ?>
              <option value="<?= $course->getId() ?>"><?= $course->getCourseName() ?> (<?= $course->getSubjectName() ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Выберите вопросы для урока:</label>
            <div class="question-list-container">
              <div class="question-search">
                <input type="text" id="questionSearch" placeholder="Поиск вопросов...">
              </div>
              <div class="question-list">
                <?php if ($questions): ?>
                <?php foreach ($questions as $question): ?>
                <div class="question-item">
                  <input type="checkbox" id="q<?= $question->getId() ?>" name="question_ids[]" value="<?= $question->getId() ?>">
                  <label for="q<?= $question->getId() ?>">
                    <span class="question-text"><?= $question->getQuestion() ?></span>
                    <span class="question-answer"><?= $question->getAnswer() ?></span>
                  </label>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="no-questions">Вопросы не найдены.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="form-right-column">
          <div class="form-group">
            <label for="description">Описание урока:</label>
            <textarea id="description" name="description" placeholder="Поле для информации урока..." required></textarea>
          </div>
        </div>
      </div>

      <button type="submit" class="submit-btn">Создать урок</button>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('questionSearch');
    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const questions = document.querySelectorAll('.question-item');

      questions.forEach(question => {
        const text = question.textContent.toLowerCase();
        question.style.display = text.includes(searchTerm) ? 'block' : 'none';
      });
    });
  });
</script>

</main>

<footer>
    <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
    <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>






