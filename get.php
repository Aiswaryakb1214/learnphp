<html>
    <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Page</title>
</head>
<body>
    <form action="get.php" method="GET">
        <label for="name">Enter ur name</label><br>
        <input type="text" name="name" id="name"><br>
        <input type="submit">
    </form>
    <?php
      $name = $_GET["name"];//to store the value of name from url
      echo "Your name is $name";
     ?>
 </body>    
</html>