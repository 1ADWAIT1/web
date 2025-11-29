<?php
include "db.php";
$msg = "";

if (isset($_POST['save'])) {
    $cno   = $_POST['cno'];
    $name  = $_POST['cname'];
    $addr  = $_POST['addr'];
    $phone = $_POST['phone'];

    $q = "INSERT INTO consumers(consumer_no, consumer_name, address, phone)
          VALUES('$cno', '$name', '$addr', '$phone')";
    if (mysqli_query($conn, $q)) {
        $msg = "Consumer saved.";
    } else {
        $msg = "Error saving consumer.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consumer Registration</title>
</head>
<body>
<h2>Consumer Registration</h2>

<form method="post" action="consumer_registration.php">
    Consumer Number: <input type="text" name="cno" required><br>
    Consumer Name  : <input type="text" name="cname" required><br>
    Address        : <textarea name="addr" required></textarea><br>
    Phone          : <input type="text" name="phone" required><br>
    <input type="submit" name="save" value="Save">
    <input type="reset" value="Clear">
</form>

<p><?php echo $msg; ?></p>
<p><a href="admin_home.php">Back to Admin Home</a></p>
</body>
</html>
