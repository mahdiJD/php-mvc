<?php

namespace Base\Models;

class Article extends Model
{
    private $connection;
    private $articlesTable = 'articles';

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function create(array $data)
    {
        $query = "
            INSERT INTO $this->articlesTable
                (title, content, user_id, category_id)
            VALUES
                (:title, :content, :user_id, :category_id);
        ";

        $statement = $this->connection->prepare($query);
        return $statement->execute([
            'title' => $data['articleTitle'],
            'content' => $data['articleContent'],
            'user_id' => $data['usrId'],
            'category_id' => $data['catId'],
        ]);
    }

    public function read($params = null)
    {
        $query = "
        SELECT
            $this->articlesTable.id as articleId,
            title as articleTitle,
            content as articleBody,
            created_at as time,
            category_name as catName,
            first_name as authorFirstName,
            last_name as authorLastName
        FROM
            $this->articlesTable
        LEFT JOIN categories ON
            $this->articlesTable.category_id = categories.id
        LEFT JOIN users ON
            $this->articlesTable.user_id = users.id
    ";

        $params = $this->validQuery($params);
        if ($params) {
            $query .= " WHERE ";
            foreach ($params as $index => $value) {
                $query .= $index . '=' . ":$index" ;
                $query .= $index == array_key_last($params) ? '' : ' AND ';
            }
        }
        $query .= ";";
//        dd($query);
        $statement = $this->connection->prepare($query);
        $statement->execute($params ?? $params);
        return $statement;
    }

    public function readById(int $id)
    {
//        if (is_numeric($id) && $id > 0) {
            $query = "
            SELECT
                $this->articlesTable.id as articleId,
                title as articleTitle,
                content as articleBody,
                created_at as time,
                category_name as catName,
                first_name as authorFirstName,
                last_name as authorLastName
            FROM
                $this->articlesTable
            LEFT JOIN categories ON
                $this->articlesTable.category_id = categories.id
            LEFT JOIN users ON
                $this->articlesTable.user_id = users.id
            WHERE
                $this->articlesTable.id = ?
        ";
            $statement = $this->connection->prepare($query);
            $statement->execute([$id]);
            return $statement;
//        }
    }
    public function readId(int $id)
    {
//        if (is_numeric($id) && $id > 0) {
        $query = "
            SELECT
                $this->articlesTable.id as articleId,
                user_id as userId
            FROM
                $this->articlesTable
            WHERE
                $this->articlesTable.id = ?
        ";
        $statement = $this->connection->prepare($query);
        $statement->execute([$id]);
        return $statement;
//        }
    }

    public function update(int $id, array $data)
    {
        $query = "
            UPDATE $this->articlesTable
            SET
                user_id = :user_id,
        ";
        $dataUpdate = [
            'id' => $id,
            'user_id' => $data['usrId'],
        ];
        if (isset($data['articleTitle']) && $data['articleTitle'] != ''){
            $dataUpdate['title'] = $data['articleTitle'];
            $query .= "
                title = :title,";
        }
        if (isset($data['articleContent']) && $data['articleContent'] != ''){
            $dataUpdate['content'] = $data['articleContent'];
            $query .= "
                content  = :content,";
        }
        if (isset($data['catId']) && $data['catId'] != ''){
            $dataUpdate['category_id'] = $data['catId'];
            $query .= "
                category_id = :category_id";
        }

        $query .= "
            WHERE id = :id ;";

        $statement = $this->connection->prepare($query);
//        dd($dataUpdate );
        return $statement->execute($dataUpdate);
    }

    public function delete(int $id)
    {
        $query = "DELETE FROM $this->articlesTable WHERE id = :id;";
        $statement = $this->connection->prepare($query);
        return $statement->execute([
            'id' => $id,
        ]);
    }
}