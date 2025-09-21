<?php
namespace Base\Controllers;

use Base\Models\Article;
use Core\BaseController;
use Base\Config\Database;
use Base\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class DefaultController extends BaseController
{
    public function index($id = null , $params = null)
    {
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
        header("Access-Control-Allow-Headers: Authorization");

        switch ($this->requestMethod) {
            case 'GET':
                if ( $id && is_numeric($id) && $id > 0) {
                    $this->getArticleById($id);
                } elseif ( $id ) {
                    $this->throwError(406, 'The ID parameter should be positive numeric.');
                } else {
                    $this->getAllArticles($params);
                };
                break;
            case 'POST':
                $this->createNewArticle();
                break;
            case 'PUT':
                if (isset($id) && is_numeric($id) && $id > 0) {
                    $this->updateArticleById($id);
                } else {
                    $this->throwError(406, 'The ID parameter is required.');
                }
                break;
            case 'DELETE':
                if (isset($id) && is_numeric($id) && $id > 0) {
                    $this->deleteArticleById($id);
                } else {
                    $this->throwError(406, 'The ID parameter is required.');
                }
                break;
            default:
                break;
        }
    }

    public function getArticleById(int $id)
    {
        $articleModel = new Article((new Database())->connect());
        $result = $articleModel->readById($id);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        if ($result) {
            $this->returnResponse(200, $result);
        } else {
            $this->returnResponse(404, "No article found with id of $id");
        }
    }
    public function getAllArticles($params = null)
    {
        $articleModel = new Article((new Database())->connect());
        $result = $articleModel->read($params);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        if ($result) {
            $this->returnResponse(200, $result);
        } else {
            $this->returnResponse(200, 'No articles found.');
        }
    }
    public function createNewArticle()
    {
//        try {
        $this->validate();

        $userId = $this->validateUser();

            $articleModel = new Article((new Database())->connect());
            $this->request['request_params']['usrId'] = $userId;
            $isInserted = $articleModel->create($this->request['request_params']);

            if ($isInserted) {
                $this->returnResponse(201, 'New article added.');
            } else {
                $this->returnResponse(501, 'Unable to add a new article.');
            }
//        } catch (\Exception $e) {
//            echo $e->getMessage();
//        }
    }
    public function updateArticleById(int $id)
    {
        $userId = $this->validateUser();
        $this->canChange($id,$userId);

        $articleModel = new Article((new Database())->connect());
        $this->request['request_params']['usrId'] = $userId;
        $isUpdated = $articleModel->update($id, $this->request['request_params']);

        if ($isUpdated) {
            $this->returnResponse(200, 'The article updated.');
        } else {
            $this->returnResponse(501, 'Unable to update the article.');
        }
    }

    public function deleteArticleById(int $id)
    {

        $this->canChange($id,$this->validateUser());
        $articleModel = new Article((new Database())->connect());
        $isDeleted = $articleModel->delete($id);

        if ($isDeleted) {
            $this->returnResponse(200, 'The article deleted.');
        } else {
            $this->returnResponse(501, 'Unable to delete the article.');
        }
    }

    private function validate(){
        $this->validateRequest();

        if ( !isset($this->request['request_params']['articleTitle']) )
            $this->throwError(400, "The articleTitle field is required.");
        else
            $this->validateParams('articleTitle', @$this->request['request_params']['articleTitle']);
        if ( !isset($this->request['request_params']['articleContent']) )
            $this->throwError(400, "The articleContent field is required.");
        else
            $this->validateParams('articleContent', @$this->request['request_params']['articleContent']);
        if ( !isset($this->request['request_params']['catId']) )
            $this->throwError(400, "The catId field is required.");
        else
            $this->validateParams('catId', @$this->request['request_params']['catId']);
    }
    private function validateUser()
    {
        $token = $this->getBearerToken();
        $payload = JWT::decode($token, new Key(parent::JWT_SECRET_KEY,'HS512'));

        $user = new User((new Database())->connect());
        $result = $user->fetchUserById($payload->userId);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);

        if (!$result) {
            $this->throwError(401, 'No user found');
        }
        return $payload->userId;
    }
    private function canChange($id,$user)
    {
        $articleModel = new Article((new Database())->connect());
        $result = $articleModel->readId($id);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);

//        dd( $result[0]['userId'] !== $user );
        if ( ! isset($result[0]['userId']) )
            $this->throwError(404, 'not fond');
        if ($result[0]['userId'] !== $user )
            $this->throwError(403, 'No user '. $result[0]['userId']);
    }
}