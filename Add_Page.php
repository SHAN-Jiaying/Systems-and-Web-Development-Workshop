<?php

// add the species of fruits with amount and prices stored in database.

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$add = $_POST["add"];
$addbp = $_POST["addBuyer_prize"];
$addsp = $_POST["addSeller_prize"];
$addamt = $_POST["addAmount"];
$sql = "INSERT INTO `fruit` (`pid`, `fruit`, `price`, `amount`, `sellerprice`) VALUES (NULL, '$add', '$addbp', '$addamt', '$addsp')";

//query
$result = $conn->query($sql);

//if the query returns some record, that means the addition are done in the DB.
if($result>0) {
    echo "You have add the fruit ".$add." with the seller price ".$addsp."RMB/kg, buyer price ".$addbp."RMB/kg, and the amount ".$addamt."kg successfully!";
    echo "<br><br> Go back to   <a href='Admin_Page.php'> Admin Page </a>";
    echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a><br><br><br>";
} else {
	echo "Fail to add!<br>";
}
    echo "The date is: ".date("Y-m-d",strtotime("+0 day")). "";
?>