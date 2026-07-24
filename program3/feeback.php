
<?php

include("db.php");

if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $message=$_POST['message'];

        $sql="INSERT INTO feedback (NAME,EMAILID,MESSAGE) values('$name','$email','$message')";


        if(mysqli_query($conn,$sql))
            {
                echo"<script>alert('feedback submitted successfully');</script>";
            }
            else
                {
                echo"error";
            }
    }






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
<label>Name:</label>
<input type="text" name="name" required><br><br>
<label>Email</label>
<input type="text" name="email" requires><br><br>
<label>Feedback</label>
<textarea name="message" rows="5" ></textarea><br>
<button type="submit" name="submit">Submit</button>

</form>
<a href="./view.php">view feedback</a>
</body>
</html>