<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        echo "My Associative array"."<br>";
        $Man=array("Dhanushka"=>21,"Mahesh"=>25);
        $Man["Eranga"]=35;
        foreach($Man as $key=>$value){
            echo $value." ";
        }

    ?>
    
</body>
</html>