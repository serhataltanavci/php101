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
    <div class="variables">
    <p>variables</p>
    <p>string interpolation bla bla</p>
   <h4>after javascript, php feels funny :)   </h4>

        <?php
        $someVar = "3131";
        $someString = "asdf";
        ?>


        <p> $someVar = '3131' as you see $someVar+31 = <?php echo $someVar +
            31; ?> <p> $someString . 31 = <?php echo $someString . 3131; ?> </p>
        <p>someString ." " . 31 =
            <?php echo $someString . " " . 3131; ?>
        </p>
       </div>
</body>
