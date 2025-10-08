<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Employee Payslip</h4>
        </div>
        <div class="card-body">
            <?php
                if($_SERVER['REQUEST_METHOD'] == "POST"){
                    $fullname = htmlspecialchars($_POST['fullname']);
                    $totalDays = htmlspecialchars($_POST['totalDays']);
                    $dailyRate = htmlspecialchars($_POST['dailyRate']);
                    $cash = htmlspecialchars($_POST['cash']);
                    
                }else{

                    echo "<div class='alert alert-danger'>No data received.</div>";
                    exit();

                }
                $fdrate = number_format($dailyRate, 2, ".", ",");
                $grossPay = $totalDays * $dailyRate;
                $fgrosspay = number_format($grossPay, 2, ".", ",");
                $tax = 0.2 * $dailyRate;
                $ftax = number_format($tax, 2, ".", ",");
                $sss = $grossPay * 0.015;
                $fsss = number_format($sss, 2, ".", ",");
                $pagibig = 50;
                $fpagibig = number_format($pagibig, 2, ".", ",");
                $totalDeduction = $tax + $sss + $pagibig + $cash;
                $ftotalDeduction = number_format($totalDeduction, 2, ".", ",");
                $netPay = $grossPay - $totalDeduction;
                $fnetPay = number_format($netPay, 2, ".", ",");


                

            ?>


            
           
            <ul class="list-group">
                <li class="list-group"><strong>Employee Name:</strong> <?php echo $fullname; ?> </li>
                <li class="list-group"><strong>Total Days Worked:</strong> <?php echo "₱$totalDays";?> </li>
                <li class="list-group"><strong>Daily Rate:</strong> <?php echo "₱$fdrate";?> </li>
                <li class="list-group"><strong>Gross Pay:</strong> <?php echo "₱$fgrosspay";?> </li>
                <li class="list-group"><strong>Tax (2%):</strong> <?php echo "₱$ftax";?> </li>
                <li class="list-group"><strong>SSS (1.5%):</strong> <?php echo "₱$fsss";?> </li>
                <li class="list-group"><strong>Pag-IBIG:</strong> <?php echo "₱$fpagibig";?> </li>
                <li class="list-group"><strong>Cash Advance:</strong> <?php echo "₱$cash";?> </li>
                <li class="list-group"><strong>Total Deductions:</strong> <?php echo "₱$ftotalDeduction";?> </li>
                <li class="list-group"><strong>Net Pay:</strong> <?php echo "₱$fnetPay";?> </li>
            </ul>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">Back </a> &nbsp; <a href="index.php" class="btn btn-primary">Print Payslip </a>
                
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>