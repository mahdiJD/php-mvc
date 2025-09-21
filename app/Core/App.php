<?php
namespace Core;
class App
{
    private $controller;
    private $action;
    private $params ;
    private array $query = [];

    private function parseUrl()
    {
        $request = filter_var($_SERVER['REQUEST_URI'], FILTER_SANITIZE_URL);

        $lastElement = explode('?', $request);
        $request = $lastElement[0];
        $this->query = isset($lastElement[1]) ? explode('&', $lastElement[1]) : [];

        $request = strrpos( $request , '/') == strlen( $request ) - 1 ? $request : $request . '/';
        return $request;
    }

    public function __construct()
    {
        $url = $this->parseUrl();
        $routing = new Routing;

        $routing->findRout($url, $this->controller, $this->action, $this->params );

        call_user_func_array([$this->controller, $this->action], [$this->params,$this->query]);
    }
}