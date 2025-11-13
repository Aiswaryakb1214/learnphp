<html>
    <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Page</title>
</head>
<body>
    <form action="post.php" method="POST">

        <label for="name">Enter ur user name</label><br>
        <input type="text" name="name" id="name"><br>
        <label for="password">Enter ur password</label><br>
        <input type="password" name="password" id="password"><br>
        <input type="submit">
    </form>
    <?php
      $name = $_POST["name"];//to store the value of name from url
      $password = $_POST["password"];//for security use post method instead of get method

      echo "Your have entered your details successfully.";
     ?>
 </body>    
</html>