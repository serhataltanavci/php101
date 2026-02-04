<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo</title>
    <style>
        body {
            background-color: #110f0f;
            display: flex;
            flex-direction: column;
            height:100vh;
            margin:0;
            font-family:sans-serif;
            color: #f0f0f0;

        }
    </style>
</head>
<body>
    <div class="variables"> 
    <p>variables</p>
    <p>string interpolation bla bla</p>
   <h4>after javascript, php feels funny :)   </h4>
    
        <?php
        $someVar = '3131';
        $someString = 'asdf';
        
        ?>


        <p> $someVar = '3131' as you see $someVar+31 = <?php echo $someVar+31 ?> <p> $someString . 31 = <?php echo $someString . 3131 ?> </p>
        <p>someString ." " . 31 =
            <?php echo $someString ." " . 3131 ?>
        </p>
       </div>

       <div class="ifelse">
        <p>if else</p>
       
        <h3> have you read this book</h3>

        <?php 
            $name = "~some book name";
            $read = false;
        if ($read){
             $message= "have you read this book $name";
        } 
        else {
            $message= "you should read this book $name";
        }
        ?> 

        <h2> <?php echo $message; ?> </h2>
        <h6> <?=  $message; ?> </h6>
        </div>
        <div class="arrays">
        <p>arrays</p>
        <?php
        $books = ["Who is dreaming who", "am i lonely", "transhumanism for beginners", "the art of war"];
        ?>
        
        <h1>Reccomended books</h1>
        <ul>
            <?php 
            foreach ($books as $book ) {
                echo "<li>$book</li>";
            }
        ?>
        </ul>
    <!-- and another method -->
         <?php foreach ($books as $book) : ?> <!-- no more curly braces, rest is html  -->
        <li> reccomended book : <?= $book ?></li>
        <?php endforeach; ?>

        </div>

        <div class="assoc-array">
        <p>associative arrays</p>
      <?php
        $myFavBooks = [ [
            "philosophy" => "the republic",
            "science" => "a brief history of time",
            "fiction" => "1984"
        ],[
            "philosophy" => "beyond good and evil",
            "science" => "the selfish gene",
            "fiction" => "brave new world"
        ],
        [
            "philosophy" => "thus spoke zarathustra",
            "science" => "cosmos",
            "fiction" => "fahrenheit 451"
        ]];
        ?>
        <h2> My favorite books by category </h2>
        <ul> 
            <?php 
            foreach ($myFavBooks as $book ) : ?> 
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