<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$del = $_POST["del"];
//$sql = "DELETE FROM fruit WHERE fruit='$del'";

//query
//$result = mysqli_query($conn, $sql);

$sql = "SELECT fruit FROM fruit";
$result = mysqli_query($conn,$sql);
//if the query returns some record, that means username and password are in the DB.
if($result>0) {
    $temp = 0;
    while ($row=mysqli_fetch_array($result)) {
        if ($row['fruit'] == $del) {
            $sql = "DELETE FROM fruit WHERE fruit='$del'";
            $result = mysqli_query($conn, $sql);
            $temp = 1;
            echo "You have delete the fruit ".$del." successfully!";
            echo "<br><br> Go back to   <a href='Admin_Page.php'> Admin Page </a>";
            echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
        }
    }
    if ($temp == 0) {
        echo "Fail to delete!<br>";
        echo "Maybe the name of the fruit you input is wrong.<br>";
        echo "Or the fruit you input does not exist in our shop.<br>";
        echo "<br> Go back to   <a href='Admin_Page.php'> Admin Page </a>";
    }
} else {
	echo "Fail to delete!<br>";
}
  
echo "The date is: ".date("Y-m-d",strtotime("+0 day")). "";
?>