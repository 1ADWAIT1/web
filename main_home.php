<?php
include "db.php";

$result_text = "";

if (isset($_POST['search'])) {
    $cno = $_POST['consumer_no'];
    $q = "SELECT * FROM bills WHERE consumer_no='$cno' ORDER BY bill_id DESC LIMIT 1";
    $res = mysqli_query($conn, $q);

    if ($row = mysqli_fetch_assoc($res)) {
        $result_text = "Consumer No: " . $row['consumer_no'] .
                       "<br>Month: " . $row['bill_month'] .
                       "<br>Year: " . $row['bill_year'] .
                       "<br>Units: " . $row['units'] .
                       "<br>Amount: Rs. " . $row['amount'];
    } else {
        $result_text = "No bill found for this consumer.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Main Home</title>
</head>
<body>
<h2>Online Electricity Bill Generation</h2>

<h3>Search Bill (User)</h3>
<form method="post" action="main_home.php">
    Consumer Number:
    <input type="text" name="consumer_no" required>
    <input type="submit" name="search" value="Search">
</form>

<p><?php echo $result_text; ?></p>

<h3>Admin Login</h3>
<form method="post" action="admin_home.php">
    User Name: <input type="text" name="admin_user"><br>
    Password : <input type="password" name="admin_pass"><br>
    <input type="submit" value="Login">
</form>
</body>
</html>
