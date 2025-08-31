<?php

// Edit the amount and the prices of the fruit in the fruit store

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$bp = $_POST["buyer_prize"];
$sp = $_POST["seller_prize"];
$Amount = $_POST["amount"];
$select = $_POST["select"];  
$sql = "SELECT price, amount, sellerprice FROM fruit WHERE fruit='$select'";

//query
$result = $conn->query($sql);

//if the query returns some record, that means the change of the prices and amount are done in the DB.
if($result->num_rows > 0) {
    $row = $result->fetch_array();
    echo "Edit the information successfully!<br>";
    echo "You have changed the buyerprice of each ".$select." into ".$bp."RMB/kg.<br>";
    echo "You have changed the sellerprice of each ".$select." into ".$sp."RMB/kg.<br>";
    echo "You have changed the amount of ".$select." into ".$Amount."kg.<br>";
    echo "The date is: ".date("Y-m-d",strtotime("+0 day")). "";
    $sql = "UPDATE fruit SET price='$bp', amount='$Amount', sellerprice='$sp' WHERE fruit='$select'";
    $result = $conn->query($sql);
    echo "<br><br> Go back to   <a href='Admin_Page.php'> Admin Page </a>";
    echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
} else {
	echo "Fail to admin!";
}
    //echo "The date is: ".date("Y-m-d",strtotime("+1 day")). "";
?>