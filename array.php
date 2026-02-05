<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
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
    <div class="arrays">
    <p>arrays</p>
    <?php $books = [
        "Who is dreaming who",
        "am i lonely",
        "transhumanism for beginners",
        "the art of war",
    ]; ?>

    <h1>Reccomended books</h1>
    <ul>
        <?php foreach ($books as $book) {
            echo "<li>$book</li>";
        } ?>
    </ul>
<!-- and another method -->
     <?php foreach (
         $books
         as $book
     ): ?> <!-- no more curly braces, rest is html  -->
    <li> reccomended book : <?= $book ?></li>
    <?php endforeach; ?>

    </div>

    <div class="assoc-array">
    <p>associative arrays</p>
  <?php $myFavBooks = [
      [
          "philosophy" => "the republic",
          "science" => "a brief history of time",
          "fiction" => "1984",
      ],
      [
          "philosophy" => "beyond good and evil",
          "science" => "the selfish gene",
          "fiction" => "brave new world",
      ],
      [
          "philosophy" => "thus spoke zarathustra",
          "science" => "cosmos",
          "fiction" => "fahrenheit 451",
      ],
  ]; ?>
    <h2> My favorite books by category </h2>
    <ul>
        <?php foreach ($myFavBooks as $book): ?>
           <li>
            Science: <?= $book["science"] ?>,
            Philosophy: <?= $book["philosophy"] ?>,
            Fiction: <?= $book["fiction"] ?>
           </li>
        <?php endforeach; ?>
    </ul>
    </div>
</body>
</html>
