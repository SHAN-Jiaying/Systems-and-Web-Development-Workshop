<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$sql = "SELECT fruit, amount FROM shoppingCart";

//query
$result = mysqli_query($conn, $sql);

//if the query returns some record, that means username and password are in the DB.
if(mysqli_num_rows($result)>0) {
    $total = 0;
    echo "Thanks for buying!<br>";
    while ($row=mysqli_fetch_array($result)) {
        $sql1 = "SELECT price, amount FROM fruit WHERE fruit='$row[0]'";
        $result1 = mysqli_query($conn,$sql1);
        $row1=mysqli_fetch_array($result1);
        if ($row1[1] < $row[1]) {
            echo "Sorry, we do not have enough ".$row[0]." for you to buy!<br>";
            echo "Please change the amount of fruit or you can buy other fruit.<br>";
        }
        else {
            $price = $row[1] * $row1[0];
            $total += $price;
            $new_num = $row1[1] - $row[1];
            if ($row[1] > 0) {
                echo "You have bought ".$row[1]."kg ".$row[0]." where the price for one is ".$row1[0]."RMB/kg.<br>";
                echo "The total price for this kind of fruit is ".$price."RMB.<br>";
            }
            $sql2 = "UPDATE fruit SET amount='$new_num' WHERE fruit='$row[0]'";
            $result2 = mysqli_query($conn, $sql2);
            //echo "<br><br> Go back to   <a href='Buyer_Page.php'> Buyer Page </a>";
            //echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
            $sql2 = "SELECT cashFlow FROM cash";
            $result2 = mysqli_query($conn, $sql2);
            $row2 = mysqli_fetch_array($result2);
            $cash = $row2[0] + $price;
            $temp = $row2[0];
            $sql2 = "UPDATE cash SET cashFlow='$cash' WHERE cashFlow='$temp'";
            $result2 = mysqli_query($conn, $sql2);
        }
    }
    echo "<br>The total price is ".$total."RMB.<br>";
    echo "The date is: ".date("Y-m-d",strtotime("+0 day")). "";
    echo "<br><br> Go back to   <a href='Buyer_Page.php'> Buyer Page </a>";
    echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
    $sql = "truncate table shoppingCart";
    $result = mysqli_query($conn, $sql);
} else {
	echo "There are not any fruits in your shopping cart.<br>";
    echo "Please choose the fruits first.<br>";
    echo "The date is: ".date("Y-m-d",strtotime("+1 day")). "";
    echo "<br><br> Go back to   <a href='Buyer_Page.php'> Buyer Page </a>";
}
        
//echo "The date is: ".date("Y-m-d",strtotime("+1 day")). "";
?>