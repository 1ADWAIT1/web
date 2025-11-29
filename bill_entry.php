<?php
include "db.php";
$msg = "";
if (isset($_POST['save_bill'])) {
    $cno   = $_POST['cno'];
    $month = $_POST['month'];
    $year  = $_POST['year'];
    $prev  = $_POST['prev_read'];
    $curr  = $_POST['curr_read'];
    $due   = $_POST['due'];

    $units  = $curr - $prev;
    if ($units < 0) $units = 0;
    $amount = $units * 5;
    $q = "INSERT INTO bills
          (consumer_no, bill_month, bill_year, prev_reading, curr_reading, units, amount, due_date)
          VALUES('$cno', '$month', $year, $prev, $curr, $units, $amount, '$due')";

    if (mysqli_query($conn, $q)) {
        $msg = "Bill saved. Amount = Rs. $amount";
    } else {
        $msg = "Error saving bill.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bill Entry</title>
</head>
<body>
<h2>Bill Entry</h2>
<form method="post" action="bill_entry.php">
    Consumer Number : <input type="text" name="cno" required><br>
    Month          : <input type="text" name="month" required><br>
    Year           : <input type="number" name="year" required><br>
    Previous Reading: <input type="number" name="prev_read" required><br>
    Current Reading : <input type="number" name="curr_read" required><br>
    Due Date        : <input type="date" name="due"><br>
    <input type="submit" name="save_bill" value="Save Bill">
    <input type="reset" value="Clear">
</form>
<p><?php echo $msg; ?></p>
<p><a href="admin_home.php">Back to Admin Home</a></p>
</body>
</html>
