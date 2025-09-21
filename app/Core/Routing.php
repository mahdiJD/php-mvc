<?php

namespace Core;
class Routing
{
    public array $routes = [
        [
            'route' => '/api/v1/articles/{?id}',
            'module' => 'Base',
            'controller' => 'DefaultController',
            'requestMethod' =>  [
                'POST' => 'createNewArticle',
                'GET' => ['getAllArticles','getArticleById'],
                'PUT' => 'updateArticleById',
                'DELETE' => 'deleteArticleById',
            ],
        ],
        [
            'route' => '/api/v1/signup/',
            'module' => 'Api',
            'controller' => 'UserController',
            'requestMethod' =>  [
                'POST' => 'signup',
            ],
        ],
        [
            'route' => '/api/v1/auth/',
            'module' => 'Api',
            'controller' => 'UserController',
            'requestMethod' =>  [
                'POST' => 'auth'
            ],
        ],
    ];
    public function findRout($url, &$controller, &$action, &$params)
    {
        if ($url == '/'){
            $routes = PHP_EOL .
                "<h1>this is an api base aplication</h1>" .
                PHP_EOL . 'support these routes' .
                PHP_EOL . PHP_EOL . '<ul>' . PHP_EOL;
            foreach ($this->routes as $route){
                $routes .= '<li>' . $route['route']  . '</li>' . PHP_EOL;
            }
            $routes .= '</ul>' . PHP_EOL;
            echo $routes;
            exit();
        }

        foreach ($this->routes as $route) {
            $pureRout = preg_replace('/\{\?[a-z]+}/','', $route['route']);
            if (
                ( $hasParam = $pureRout == substr(
                    $url,
                    0,
                    strrpos( $url , '/',-2)+1 // param offset
                    )
                ) // => show
                || $pureRout == $url  // => index
                && file_exists('../app/' . $route['module'] . '/Controllers/' . $route['controller'] . '.php')
            ) {
                $dynamicControllerName = "\\" . $route['module'] . "\Controllers\\" . $route['controller'];
                $controller = new $dynamicControllerName;

                if( !isset( $route['requestMethod'][$controller->requestMethod]) ) {
                    $controller->throwError(405, 'Method Not Allowed. The only method that is acceptable is ' . $route['requestMethod']);
                }
                $action =  $route['requestMethod'][$controller->requestMethod];
                if (is_array($action)) {
                    $hasParam ? $action = $action[1] : $action = $action[0];
                }

                $hasParam ? $params = substr($url,strrpos( $url , '/',-2)+1,-1) : $params = null;
//                dd();
                if ( $hasParam && !(is_numeric($params) && $params > 0)  )
                    $controller->throwError(406, 'The ID parameter should be positive numeric.');
                if (in_array($controller->requestMethod , ['PUT','DELETE'] ) && !$hasParam)
                    $controller->throwError(406, 'The ID parameter is required .');
                break;
            } else {
                $controller = new BaseController;
                $action = 'notfound';
            }
        }
    }
}