<?php

require_once "../classes/book.php";
$bookObj = new Book();

$book = ["title"=>"", "author"=>"", "genre"=>"","publication_yr"=>"" ];
$errors = ["title"=>"", "author"=>"", "genre"=>"","publication_yr"=>"" ];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_yr"] = trim(htmlspecialchars($_POST["publication_yr"]));

    if(empty($book["title"])){
        $errors["title"] = "Title is required";
    }elseif($bookObj->isBookExist($book["title"])){
        $errors["title"] = "Title already exists.";
    }

    if(empty($book["author"])){
        $errors["author"] = "Author is required";
    }

    if(empty($book["genre"])){
        $errors["genre"] = "genre is required";
    }

    if(empty($book["publication_yr"])){
        $errors["publication_yr"] = "Publication year is required";
    }elseif($book["publication_yr"] >= 2026 ){
         $errors["publication_yr"] = "Future time is not allowed.";
    }

    if(empty(array_filter($errors))){
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publication_yr = $book["publication_yr"];

        if($bookObj->addBook()){
            header("Location: viewBook.php");
        }else{
            echo "failed";
        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        label{
            display: block;
            margin-top: 10px;
        }
        span, .error{ color: red; margin: 0;}
        input[type="submit"]{
            margin-top: 10px;
            padding: 10px;
            cursor: pointer;
        }

    </style>
</head>
<body>
    <h1>Add Product</h1>
    <form action="" method="post">
        <label for="">Field with <span>*</span> is required</label><br>

        <label for="title">Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= $book["title"] ?>">
        <p class="error"><?= $errors["title"]?></p>

        <label for="author">Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= $book["author"] ?>">
        <p class="error"><?= $errors["author"]?></p>

        <label for="genre">Genre <span>*</span></label>
        <select name="genre" id="genre">
            <option value="">--Select genre--</option>
            <option value="history" <?= (isset($book["genre"]) && $book["genre"] == "history")? "selected":"" ?> >History</option>
            <option value="science" <?= (isset($book["genre"]) && $book["genre"] == "science")? "selected":"" ?> > Science</option>
            <option value="fiction" <?= (isset($book["genre"]) && $book["genre"] == "fiction")? "selected":"" ?> >fiction</option>
        </select>
        <p class="error"><?= $errors["genre"]?></p>

        <label for="publication_yr">Publication year <span>*</span></label>
        <input type="number" name="publication_yr" id="publication_yr" value="<?= $book["publication_yr"] ?>">
        <p class="error"><?= $errors["publication_yr"]?></p>

        <input type="submit" value="Save Book">


    </form>
</body>
</html>
