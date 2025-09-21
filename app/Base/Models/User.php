<?php
namespace Base\Models;

//use Core\Interfaces\UserInterface;

class User
{
    private $connection;
    private $usersTable = "users";

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function fetchUserById(int $id)
    {
        $query = "
            SELECT
                *
            FROM
                $this->usersTable
            WHERE
                id = ?
        ";
        $statement = $this->connection->prepare($query);
        $statement->execute([$id]);
        return $statement;
    }

    private function emailAlreadyExists(string $email)
    {
        $query = "
            SELECT
                *
            FROM
                $this->usersTable
            WHERE
                email = ?
        ";
        $statement = $this->connection->prepare($query);
        $statement->execute([$email]);
        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        if ($this->emailAlreadyExists($data['mail'])) {
            return false;
        } else {
            $salt = rand(1_000_000, 9_999_999);
            $query = "
                INSERT INTO $this->usersTable
                    (first_name, last_name, email, password, salt)
                VALUES
                    (:first_name, :last_name, :email, :password, :salt);
            ";
            $statement = $this->connection->prepare($query);
            return $statement->execute([
                'first_name' => $data['firstName'],
                'last_name' => $data['lastName'],
                'email' => $data['mail'],
                'password' => md5(sha1($data['pass'] . $salt)),
                'salt' => $salt,
            ]);
        }
    }

    public function login($email, $password)
    {
        $sqlToGetSalt = $this->connection->prepare("SELECT * FROM $this->usersTable WHERE email = ?");
        $sqlToGetSalt->execute([$email]);
        $result = $sqlToGetSalt->fetchAll(\PDO::FETCH_ASSOC);
        if (!$result) {
            return false;
        }

        $user = $result[0];
        $hashedPassword = md5(sha1($password . $user['salt']));
        return $user['password'] == $hashedPassword ? $user : false;

    }
}