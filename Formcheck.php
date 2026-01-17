<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <form method="POST">

        <input type="text" name="name">
        <input type="Submit" name="submit" value="Submit">

    </form>

        

    <?php

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $name=trim($_POST['name']);

            echo $name;

        }

        if(isset($_POST['submit'])){
            echo "oky";
        }


    ?>
    
</body>
</html>