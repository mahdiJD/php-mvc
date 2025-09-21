<?php

namespace tests;

use Base\Config\Database;
use Base\Models\Article;
use Base\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use PHPUnit\Framework\TestCase;

class DefaultControllerTest extends TestCase
{
    public function testGettingAnArticleById()
    {
        $sampleArticleId = 1;
        $articleModel = new Article((new Database())->connect());
        $result = $articleModel->readById($sampleArticleId);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        $this->assertIsArray($result);
    }

    public function testGettingAllArticles()
    {
        $articleModel = new Article((new Database())->connect());
        $result = $articleModel->read();
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        $this->assertIsArray($result);
    }

    public function testCreatingANewArticle()
    {
        $tmpUserId = 1;
        $token = JWT::encode([
            'iat' => time(),
            'iss' => 'localhost',
            'exp' => time() + 60 * 60,
            'userId' => $tmpUserId,
        ], '8dc2d81404c4ca0ba23b85b941696534',
            'HS512');
        $payload = JWT::decode($token, new Key('8dc2d81404c4ca0ba23b85b941696534','HS512'));
        $user = new User((new Database())->connect());
        $result = $user->fetchUserById($payload->userId);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        if ($result) {
            $articleModel = new Article((new Database())->connect());
            $tmpParams = [
                'articleTitle' => 'Title',
                'articleContent' => 'Content',
                'usrId' => $tmpUserId,
                'catId' => 1,
            ];
            $isInserted = $articleModel->create($tmpParams);
            $this->assertTrue($isInserted);
        }
    }

    public function testUpdatingAnArticle()
    {
        $tmpUserId = 1;
        $tmpArticleId = 1;
        $token = JWT::encode([
            'iat' => time(),
            'iss' => 'localhost',
            'exp' => time() + 60 * 60,
            'userId' => $tmpUserId,
        ], '8dc2d81404c4ca0ba23b85b941696534',
            'HS512');
        $payload = JWT::decode($token, new Key('8dc2d81404c4ca0ba23b85b941696534','HS512'));
        $user = new User((new Database())->connect());
        $result = $user->fetchUserById($payload->userId);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        if ($result) {
            $articleModel = new Article((new Database())->connect());
            $tmpParams = [
                'articleTitle' => 'New article title',
                'articleContent' => 'new article content',
                'usrId' => $tmpUserId,
                'catId' => 2,
            ];
            $isUpdated = $articleModel->update($tmpArticleId, $tmpParams);
            $this->assertTrue($isUpdated);
        }
    }

    public function testDeletingAnArticle()
    {
        $tmpUserId = 1;
        $tmpArticleId = 10;
        $token = JWT::encode([
            'iat' => time(),
            'iss' => 'localhost',
            'exp' => time() + 60 * 60,
            'userId' => $tmpUserId,
        ], '8dc2d81404c4ca0ba23b85b941696534',
            'HS512');
        $payload = JWT::decode($token, new Key('8dc2d81404c4ca0ba23b85b941696534','HS512'));
        $user = new User((new Database())->connect());
        $result = $user->fetchUserById($payload->userId);
        $result = $result->fetchAll(\PDO::FETCH_ASSOC);
        if ($result) {
            $articleModel = new Article((new Database())->connect());
            $isDeleted = $articleModel->delete($tmpArticleId);
            $this->assertTrue($isDeleted);
        }
    }
}