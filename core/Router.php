<?php

declare(strict_types=1);

namespace app\core;

class Router
{
    private Request $request;
    private Response $response;

    private array $routes = [];

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    public function setGetRoute(string $path, string|array $callback): void
    {
        $this->routes[MethodEnum::GET->value][$path] = $callback;
    }

    public function setPostRoute(string $path, string|array $callback): void
    {
        $this->routes[MethodEnum::POST->value][$path] = $callback;
    }

//    public function resolve(): void
//    {
//        $uri = $this->request->getUri();//обрезка get параметов
//        $path = parse_url($uri, PHP_URL_PATH);
//
//        $method = $this->request->getMethod();
//
//        if ($method === MethodEnum::GET && preg_match("/(png|jpe?g|css|js)/", $path)) {
//            $this->renderStatic(ltrim($path, "/"));
//            return;
//        }
//
//        if (!isset($this->routes[$method->value]) || !isset($this->routes[$method->value][$path])) {
//            $this->renderStatic("404.html");
//            $this->response->setStatusCode(HttpStatusCodeEnum::HTTP_NOT_FOUND);
//            return;
//        }
//
//        $callback = $this->routes[$method->value][$path];
//
//        if (is_string($callback)) {
//            if (empty($callback)) {
//                throw new RouteException("empty callback");
//            }
//            $this->renderView($callback);
//        }
//
//        if (is_array($callback)) {
//            call_user_func($callback, $this->request);
//        }
//    }

    public function resolve(): void
    {
        $uri = $this->request->getUri();
        $path = parse_url($uri, PHP_URL_PATH);
        $method = $this->request->getMethod();

        $routes = $this->routes[$method->value] ?? [];

        foreach ($routes as $route => $callback) {
            $pattern = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '([^/]+)', $route);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                preg_match_all('#\{([a-zA-Z0-9_]+)\}#', $route, $paramNames);
                $paramNames = $paramNames[1];

                $params = array_combine($paramNames, $matches);

                if (is_array($callback)) {
                    call_user_func($callback, $params);
                    return;
                }
            }
        }

        $this->renderStatic("404.html");
        $this->response->setStatusCode(HttpStatusCodeEnum::HTTP_NOT_FOUND);
    }

//    public function renderView(string $name): void {
//        include PROJECT_ROOT."views/$name.php";
//    }

    public function renderView(string $view, array $params = []): void
    {
        $user = Application::$app->getCurrentUser();

        extract($params, EXTR_SKIP);
        include PROJECT_ROOT . "views/$view.php";
    }

    public function renderStatic(string $name): void {
        include PROJECT_ROOT."web/$name";
    }

    public function renderTemplate(string $name, array $data=[]): void
    {
        Template::View($name.'.html', $data);
    }
}