<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Demo</title>
    <style>
        body {
            display: grid;
            place-items:center;
            height:100vh;
            margin:0;
            font-family:sans-serif;

        }
    </style>
</head>
<body>
    <h4>after javascript, php feels funny :)</h4>
    
                <?php
        $someVar = '3131';
        $someString = 'asdf'
        //string interpolation bla bla
        ?>


        <p> $someVar = '3131' as you see $someVar+31 = <?php echo $someVar+31 ?> <p> $someString . 31 = <?php echo $someString . 3131 ?> </p>
        <p>someString ." " . 31 =
            <?php echo $someString ." " . 3131 ?>
        </p>
       

        <h3> have you read this book</h3>

        <?php 
            $name = "~some book name";
            $read = false;
           


                 if ($read){
             $message= "have you read this book $name";
        } else {
            $message= "you should read this book $name";
        }
        ?> 
    <h2> <?php echo $message ?> </h2>
   
</body>
</html>