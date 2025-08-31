<head>
    <style>
        img {
            width: 100px;
            height: 100px;
        }
    </style>
</head>
<body>
<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php";  

echo "<h1>Shopping Cart</h1>";

//prepare sql
$sql = "SELECT fruit, amount FROM shoppingCart";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result)<=0) {
    $sql = "SELECT fruit FROM fruit";
    $result = mysqli_query($conn,$sql);
    while ($row=mysqli_fetch_array($result)) {
        $num = $_POST["$row[0]"];
        $sql1 = "INSERT INTO `shoppingCart` (`pid`, `fruit`, `amount`) VALUES (NULL, '$row[0]', $num)";
        $result1 = mysqli_query($conn,$sql1);
    }
}
else {
    $sql = "SELECT fruit, amount FROM shoppingCart";
    $result = mysqli_query($conn,$sql);
    while ($row=mysqli_fetch_array($result)) {
        $num = $_POST["$row[0]"];
        $amount = ($num + $row[1]) < 0 ? 0 : ($num + $row[1]);
        $sql1 = "UPDATE shoppingCart SET amount='$amount' WHERE fruit='$row[0]'";
        $result1 = mysqli_query($conn,$sql1);
    }
}
$sql = "SELECT pid, fruit, amount FROM shoppingCart";
$result = mysqli_query($conn,$sql);
$total = 0;
echo "<table border='1'>";
while ($row=mysqli_fetch_array($result)) {
    if ($row[2] > 0) {
        echo "<tr>";
        echo "<td>$row[1]</td><td><img src='$row[1].jpeg' /></td><td>$row[2]kg</td><td><a href='delete.php?pid=" . $row[0] . "'>Delete</a ></td>";
        echo "</tr>";
    }
    $sql1 = "SELECT price FROM fruit WHERE fruit='$row[1]'";
    $result1 = mysqli_query($conn,$sql1);
    $row1=mysqli_fetch_array($result1);
    $total += $row[2] * $row1[0];
}
echo "</table>";
echo "The total price is <b>".$total."</b>RMB.";
echo "<br><br> Go back to   <a href='Buyer_Page.php'> Buyer Page </a>";
?>
</body>