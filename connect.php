
<?php
$b = $_POST['name'];
$c = $_POST['phone'];
$d = $_POST['email'];
$e = $_POST['address'];
$f = $_POST['event'];
$g = $_POST['duration'];
$h = $_POST['date'];
$i = $_POST['people'];
$j = $_POST['location'];
$k = $_POST['city'];
$con = mysqli_connect("localhost", "root", "", "event hub");
$sql = "insert into registers(name, phone, email, address, event, duration, date, people, location, city) values('$b', '$c', '$d', '$e', '$f', '$g', '$h', '$i', '$j', '$k')";

mysqli_query($con,$sql);

mysqli_close($con);

echo "Registration Successful!";
?>
