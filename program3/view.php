<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>VIEW FEEDBACK</h1>
    <table border="2px">
    <tr>

    <th>id</th>
    <th>name</th>
    <th>email</th>
    <th>feedback</th>
    </tr>
<?php $sql="SELECT * from feedback";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result))
    {
        ?>

    <tr>
        <td><?php echo $row['ID'];?></td>
        <td><?php echo $row['NAME'];?></td>
        <td><?php echo $row['EMAILID'];?></td>
        <td><?php echo $row['MESSAGE'];?></td>
    </tr>
    <?php
    }
    ?>

    </table>
    <A href="./feeback.php">BACK</A>
</body>
</html>