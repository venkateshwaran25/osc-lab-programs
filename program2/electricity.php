<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
      enter units consumed:
      <input type="number" name="units" required><br><br>
      <input type="submit" value="Calculate">  

    </form>
    <?php
if(isset($_POST['units']))
    {
        $units=$_POST['units'];
        if($units<=100)
            {
                $bill_amt=$units*5;
              
            }
        else if($units<=200)
            {
                $bill_amt= ((100*5)+($units-100)*7);
              
            }
            else if($units>200)
                {
                    $bill_amt= ((100*5)+(100*7)+($units-200)*10);
                    
                }
                else
                    {
                        echo"invalid input";
                    }
    echo"<h1>total bill amount:".$bill_amt."</h1>";    }
    ?>
</body>
</html>