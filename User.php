<?php
    $user=array(
        ["UserId"=>"U001","UserName"=>"Dhanushka","Address"=>"No 6 Kurunagala."],
        ["UserId"=>"U002","UserName"=>"Mahesh","Address"=>"No 54/1 Hadeniye."],
        ["UserId"=>"U003","UserName"=>"Eranga","Address"=>"No 26 Galle."]
        )
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Account Details</title>
</head>
<body>
    <table>
        <tr>
            </tr><th>User Id</th>
            <th>User Name</th>
            <th>Address</th>
        </tr>
        <?php  foreach($user as $users): ?>
            <tr>
                <td><?php  echo $users['UserId'];  ?></td>
                <td><?php  echo $users['UserName'];  ?></td>
                <td><?php  echo $users['Address'];  ?></td>
            </tr>
        <?php  endforeach;  ?>
    </table>
</body>
</html>
