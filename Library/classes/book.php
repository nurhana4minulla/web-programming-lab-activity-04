<?php

// include, include_once
// require, require_once

require_once "database.php";


class Book extends Database {
    public $id = "";
    public $title ="";
    public $author ="";
    public $genre = "";
    public $publication_yr = "";

    // protected  $db;

    // public  function __construct(){
    //     $this->db = new Database();
    // }

    public function addBook(){
        $sql = "INSERT INTO book (title,  author, genre, publication_yr) VALUE (:title, :author, :genre, :publication_yr)";
        $query = $this->connect()->prepare($sql);

        //bind
        $query->bindParam (":title", $this->title);
        $query->bindParam (":author", $this->author);
        $query->bindParam (":genre", $this->genre);
        $query->bindParam (":publication_yr", $this->publication_yr);


        return $query->execute();

    }

    public function viewBook($search="", $genre){
        $sql = "SELECT * FROM book WHERE title LIKE CONCAT('%', :search, '%') AND genre LIKE CONCAT('%', :genre, '%') ORDER BY title ASC";
        $query = $this->connect()->prepare($sql);

        $query->bindParam(":search", $search);
        $query->bindParam(":genre", $genre);

        if($query -> execute()){
            return $query -> fetchAll();
        }else{
            return null;
        }

    }

      public function isBookExist($title){
        $sql = "SELECT COUNT(*) as total FROM book WHERE title = :title";
        $query = $this->connect()->prepare($sql);
        $query->bindParam(":title", $title);
        $record = null;
        if ($query->execute()) {
            $record = $query->fetch();
        }

        if($record["total"] > 0){
            return true;
        }else{
            return false;
        }
    }
}