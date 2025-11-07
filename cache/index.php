<?php class_exists('app\core\Template') or exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title> Hello </title>
  <link rel="stylesheet" href="/css/common.css">
  
<link rel="stylesheet" href="/css/index.css">

</head>
<body>

<header>
  <h1>Онлайн-школа "Решалы"</h1>
  <nav>
    <a href="/home">Главная</a>
    <a href="/store">Все курсы</a>
    <a href="#">Мои курсы</a>
    <a href="#">Отзывы</a>
    <a href="/about">О нас</a>
    <a href="#">Личный кабинет</a>
  </nav>
</header>

<main>
  
<h2>Hello</h2>


<form action="http://127.0.0.1:8042/<?= $post_action ?>" method="post">
  <dl>
    <dt><label for="first_name">Имя</label></dt>
    <dd><input type="text" name="first_name" id="first_name"></dd>

    <dt><label for="second_name">Фамилия</label></dt>
    <dd><input type="text" name="second_name" id="second_name"></dd>

    <dt><label for="age">Возраст</label></dt>
    <dd><input type="text" name="age" id="age"></dd>

    <dt><label for="email">E-Mail</label></dt>
    <dd><input type="text" name="email" id="email"></dd>


    <dt><label for="job">РАБота</label></dt>
    <dd><input type="text" name="job" id="job"></dd>

    <dt></dt>
    <dd><input type="submit" value="submit"></dd>


  </dl>

</form>

</main>

<footer>
  <p>© 2025 Онлайн-школа "Решалы". Все права защищены.</p>
  <p>Контакты: info@reshaly.ru | Тел. +7 (900) 123-45-67</p>
</footer>

</body>
</html>





