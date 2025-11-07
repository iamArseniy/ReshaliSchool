<?php

declare(strict_types=1);

use app\controllers\AboutController;
use app\controllers\LessonController;
use app\controllers\LibraryController;
use app\controllers\HomePageController;
use app\controllers\RegistrationController;
use app\controllers\StoreController;
use app\core\Application;
use app\core\ConfigParserYAML;
use app\controllers\CreateQuestionController;
use app\controllers\LoginController;
use app\controllers\LogoutController;
use app\controllers\ClientPageController;
use app\controllers\CreateLessonController;
use app\controllers\CourseController;
use app\controllers\CreateCourseController;
use app\controllers\SuccessfulRegistered;

const PROJECT_ROOT = __DIR__ . "/../";

require PROJECT_ROOT."vendor/autoload.php";

ConfigParserYAML::load();
if ($_ENV["APP_ENV"] === "dev") {
    error_reporting(E_ALL);
    ini_set("display_errors", "1");
    ini_set("log_errors", "1");
    ini_set("error_log", sprintf("%sruntime/%s", PROJECT_ROOT, $_ENV["APP_PHP_LOG"]));
}
session_start();
$application = new Application();
$router = $application->getRouter();

$router->setGetRoute("/", [new HomePageController(), "getView"]);
$router->setGetRoute("/error", "");
$router->setGetRoute("/about", [new AboutController(), "getView"]);
$router->setGetRoute("/home", [new HomePageController(), "getView"]);
$router->setGetRoute("/registration", [new RegistrationController(), "getView"]);
$router->setPostRoute("/registration", [new RegistrationController(), "postView"]);
$router->setGetRoute("/store", [new StoreController(), "getView"]);
$router->setPostRoute("/store", [new StoreController(), "purchase"]);

$router->setGetRoute("/createQuestion", [new CreateQuestionController(), "getView"]);
$router->setPostRoute("/createQuestion", [new CreateQuestionController(), "createQuestion"]);

$router->setGetRoute("/login", [new LoginController(), "getView"]);
$router->setPostRoute("/login", [new LoginController(), "login"]);

$router->setGetRoute("/logout", [new LogoutController(), "logout"]);
$router->setGetRoute("/clientpage", [new ClientPageController(), "getView"]);

$router->setGetRoute("/library", [new LibraryController(), "getView"]);

$router->setGetRoute("/createLesson", [new CreateLessonController(), "getView"]);
$router->setPostRoute("/createLesson", [new CreateLessonController(), "createLesson"]);

$router->setGetRoute("/library/{courseId}", [new CourseController(), "getView"]);

$router->setGetRoute("/library/{courseId}/{lessonId}", [new LessonController(), "getView"]);

$router->setGetRoute("/createCourse", [new CreateCourseController(), "getView"]);
$router->setPostRoute("/createCourse", [new CreateCourseController(), "createCourse"]);

$router->setGetRoute("/successfulRegistered", [new SuccessfulRegistered(), "getView"]);

ob_start();
$application->run();
ob_flush();

