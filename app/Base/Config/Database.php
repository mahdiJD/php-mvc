<?php
namespace Base\Config;

class Database
{
    private $host = 'localhost';
    private $databaseName = 'mvcapp';
    private $username = 'newuser';
    private $password = 'mypassword';
    private $connection = null;

    public function connect()
    {
        try {
            $this->connection = new \PDO("mysql:host=$this->host;dbname=$this->databaseName", $this->username, $this->password);
            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $exception) {
            echo $exception->getMessage();
        }
        return $this->connection;
    }
}