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
        <input type="checkbox" name="subject[]" id="" value="Math">Math <br>
        <input type="checkbox" name="subject[]" id="" value="Science">Science <br>
        <input type="checkbox" name="subject[]" id="" value="English">English <br>
        <input type="checkbox" name="subject[]" id="" value="Rizal">Rizal <br>
        <input type="checkbox" name="subject[]" id="" value="Pathfit">Pathfit <br> <br>
        <input type="submit" value="Submit" name="submit"> 
    </form>
    <?php
        if(isset($_POST['submit'])){
            if(!empty($_POST['subject'])){
                echo "<h3>You selected:</h3>";
            foreach($_POST['subject'] as $subject){
                echo "$subject <br>";
             }
            }
        }else{
            echo "<p>Please select atleast one subject.</p>";
        }
    ?>
    
</body>
</html>
                                       