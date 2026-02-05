<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo</title>
    <style>
    body {
        display: flex;
        justify-content: center; /* yatay ortala */
        align-items: center;     /* dikey ortala */
        height: 100vh;
        background-color: #121212;
        color: whitesmoke;
    }
    </style>
</head>
<body>
<?php $books = [
    [
        "author" => "George Orwell",
        "title" => "1984",
        "year" => 1949,
    ],
    [
        "author" => "George Orwell",
        "title" => "Animal Farm",
        "year" => 1945,
    ],
    [
        "author" => "J.K. Rowling",
        "title" => 'Harry Potter and the Sorcerer\'s Stone',
        "year" => 1997,
    ],
    [
        "author" => "J.K. Rowling",
        "title" => "Harry Potter and the Chamber of Secrets",
        "year" => 1998,
    ],
    [
        "author" => "F. Scott Fitzgerald",
        "title" => "The Great Gatsby",
        "year" => 1925,
    ],
    [
        "author" => "F. Scott Fitzgerald",
        "title" => "Tender Is the Night",
        "year" => 1934,
    ],
]; ?>


<ul>
<?php foreach ($books as $book): ?>

        <?php if ($book["author"] === "J.K. Rowling"): ?>
        <li>
            Author: <?= $book["author"] ?>
             Title: <?= $book["title"] ?>
              Year: <?= $book["year"] ?>
            bla ba
        </li>
        <?php endif; ?>

<?php endforeach; ?>
</ul>

</body>
</html>
