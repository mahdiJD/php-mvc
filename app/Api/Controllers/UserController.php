<?php

namespace Api\Controllers;

use Base\Config\Database;
use Base\Models\Article;
use Base\Models\User;
use Core\BaseController;
use Firebase\JWT\JWT;

class UserController extends BaseController
{
    public function signup()
    {

        $this->validateRequest();
        $this->validateParams('firstName', @$this->request['request_params']['firstName'], true);
        $this->validateParams('lastName', @$this->request['request_params']['lastName'], true);
        $this->validateParams('mail', @$this->request['request_params']['mail'], true);
        $this->validateParams('pass', @$this->request['request_params']['pass'], true);

        $user = new User((new Database())->connect());
        $isAdded = $user->create($this->request['request_params']);
        if ($isAdded) {
            $this->returnResponse(201, 'New user added.');
        } else {
            $this->returnResponse(406, 'This email has already been taken.');
        }

    }
    public function auth()
    {
        $this->validateRequest();

        $this->validateParams('mail', @$this->requestParams['mail'], true);
        $this->validateParams('pass', @$this->requestParams['pass'], true);

        $user = new User((new Database())->connect());
        $result = $user->login($this->requestParams['mail'], $this->requestParams['pass']);

        if (!$result) {
            $this->returnResponse(401, 'Email or password is incorrect.');
        } else {
            $this->generateToken($result['id']);
        }

    }
}