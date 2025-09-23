<?php

require_once "../classes/book.php";
$bookObj = new Book();

$search = "";
$genre = "";

if($_SERVER["REQUEST_METHOD"] == "GET"){
    $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";

    $genre = isset($_GET["genre"])? trim(htmlspecialchars($_GET["genre"])) : "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Book</title>

    <style>
        table, tr, td{
            border-collapse: collapse;
            border: 1px solid black;
        }
        tr, td{
            padding: 10px;
        }
        a{
            text-decoration: none;
            border: 1px solid black;
            margin-bottom: 10px;
            display: inline-block;
            padding: 10px;
        }
        form{
            margin-bottom: 20px;
        }
        a:hover{
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h1>List of Books</h1>

     <form action="" method="GET">
        <label for="">Search:</label>
        <input type="search" name="search" id="search" placeholder="Search by title" value="<?= $search ?>">
        <input type="submit" value="Search">

        <select name="genre" id="genre">
            <option value="">--Select Genre--</option>
            <option value="history" <?= (isset($_GET["genre"]) && $_GET["genre"]=="history")? "selected":"" ?>>History</option>
            <option value="science" <?= (isset($_GET["genre"]) && $_GET["genre"]=="science")? "selected":"" ?>>Science</option>
            <option value="fiction" <?= (isset($_GET["genre"]) && $_GET["genre"]=="fiction")? "selected":"" ?>>Fiction</option>
        </select>
        <input type="submit" value="filter">
    </form>
    <a href="addBook.php">Add book</a>

    <table>
    
    
    <tr>
        <td>NO</td>
        <td>TITLE</td>
        <td>AUTHOR</td>
        <td>GENRE</td>
        <td>PUBLICATION YEAR</td>
    </tr>

    <?php
    $no = 1;
    foreach($bookObj->viewBook($search, $genre) as $book){
    ?> 
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_yr"] ?></td>
        </tr>
    
    <?php
    }
    ?>

    </table>
    
</body>

</html>
