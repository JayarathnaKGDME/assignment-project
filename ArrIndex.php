<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

        $arr=array("Apple","Mango");
        array_push($arr,"Orange");
        unset($arr[0]);



        foreach($arr as $a){

            echo $a." ";

        }
        echo "<br> Second way <br>";
        for($m=1;$m<count($arr);$m++){
            if($arr[$m] !== null) {  // Strict comparison to check for non-null
                echo $arr[$m] . " ";  // Print the value followed by a space
            }
        }
        echo "<br> Third way <br>";
        print_r($arr);
    ?>
    
</body>
</html>