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
        <div class="ifelse">
         <p>if else</p>

         <h3> have you read this book</h3>

         <?php
         $name = "~some book name";
         $read = false;
         if ($read) {
             $message = "have you read this book $name";
         } else {
             $message = "you should read this book $name";
         }
         ?>

         <h2> <?php echo $message; ?> </h2>
         <h6> <?= $message ?> </h6>
         </div>
    </body>
    </html>
