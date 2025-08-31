<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php"; 

$sql = "SELECT cashFlow FROM cash";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
$temp = $row[0];

//prepare sql
$num    = $_POST["num"];
$select = $_POST["select"];  
$sql = "SELECT sellerprice, amount FROM fruit WHERE fruit='$select'";

//query
$result = mysqli_query($conn, $sql);

//if the query returns some record, that means username and password are in the DB.
if(mysqli_num_rows($result)>0) {
    if ($num > 100) {
        echo "Sorry, you can sell at most 100kg for each fruit.<br>";
        echo "Please change the amount of the fruit you want to sell.<br>";
        echo "<br> Go back to   <a href='Seller_Page.php'> Seller Page </a>";
    }
    else {
        $row = mysqli_fetch_array($result);
        $price = $num * $row[0];
        if ($temp - $price < 0) {
            echo "Sorry, we can not buy that much from you now.";
            echo "<br><br> Go back to   <a href='Seller_Page.php'> Seller Page </a>";
            echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
        }
        else {
            $new_num = $row[1] + $num;
            echo "Thanks for selling!<br>";
            echo "You have sold ".$num."kg ".$select." where the sellerprice for one is ".$row[0]."RMB/kg.<br>";
            echo "The total sellerprice is ".$price."RMB.<br>";
            echo "The date is: ".date("Y-m-d",strtotime("+0 day")). "";
            $sql = "UPDATE fruit SET amount='$new_num' WHERE fruit='$select'";
            $result = mysqli_query($conn, $sql);
            echo "<br><br> Go back to   <a href='Seller_Page.php'> Seller Page </a>";
            echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
            $sql = "SELECT cashFlow FROM cash";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($result);
            $cash = $row[0] - $price;
            $temp = $row[0];
            $sql = "UPDATE cash SET cashFlow='$cash' WHERE cashFlow='$temp'";
            $result = mysqli_query($conn, $sql);
        }
    }
} else {
	echo "Fail to sell!";
}
        
//echo "The date is: ".date("Y-m-d",strtotime("+1 day")). "";
?>