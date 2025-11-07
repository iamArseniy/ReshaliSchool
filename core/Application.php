<?php

declare(strict_types=1);

namespace app\core;
use app\mappers\ClientMapper;
use app\models\Client;

class Application
{
    public static Application $app;
    private Request $request;
    private Response $response;
    private Router $router;
    private Logger $logger;
    private Database $database;

    public function __construct()
    {
        self::$app = $this;
        $this->logger = new Logger(sprintf("%sruntime/%s", PROJECT_ROOT, $_ENV["APP_APP_LOG"]));
        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router($this->request, $this->response);
        $this->database = new Database(getenv("DB_DSN"), getenv("DB_USER"), getenv("DB_PASSWORD"));

    }

    public function run() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        try{
            $this->router->resolve();
        } catch (\Exception $exception){
            $this->getLogger()->error("cannot resolve route: $exception");
            $this->response->setStatusCode(HttpStatusCodeEnum::HTTP_SERVER_ERROR);
        }


    }

    public function getRequest(): Request
    {
        return $this->request;
    }

    public function getRouter(): Router
    {
        return $this->router;
    }
    /**
     * @return Logger
     */
    public function getLogger(): Logger
    {
        return $this->logger;
    }

    /**
     * @return Database
     */
    public function getDatabase(): Database
    {
        return $this->database;
    }

    public function getCurrentUser(): ?Client
    {
        if (!isset($_SESSION['id'])) {
            return null;
        }

        $mapper = new ClientMapper();
        return $mapper->findById($_SESSION['id']);
    }

}