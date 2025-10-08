<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Selection</title>
</head>
<body>
    <h2>Select Your Favorite Subject </h2>
    <form action="" method="post">
        <input type="checkbox" name="item[]" id="" value="50">Notebook (P50.00) <br>
        <input type="checkbox" name="item[]" id="" value="30">Pencil (P30.00) <br>
        <input type="checkbox" name="item[]" id="" value="100">Bag (P100.00) <br>
        <input type="checkbox" name="item[]" id="" value="200">Shoes (P200.00)<br>
        <input type="checkbox" name="item[]" id="" value="20">Eraser (P20.00) <br> <br>
        <input type="submit" value="Submit" name="submit"> 
    </form> 
    <?php
        if(isset($_POST['item'])){
            if(!empty($_POST['item'])){
                echo "<h3>You selected:</h3>";
            foreach($_POST['item'] as $price){
                echo "P".number_format($price,2)." <br>";
                $total = $total + $price;
             }
             echo "<h3>Total: P".number_format($total,2)."</h3>";
            }
        }else{
            echo "<p>Please select atleast one subject.</p>";
        }
    ?>
    
</body>
</html>