<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$user	= $_POST["usr"];	// username from login form
$pwd	= $_POST["pwd"];	// password	from login form
$select = $_POST["select"];  // usertype from login form
$sql = "SELECT username, password, usertype FROM membership WHERE username='$user' AND password='$pwd'";

//query
$result = mysqli_query($conn, $sql);

//if the query returns some record, that means username and password are in the DB.
if(mysqli_num_rows($result)>0) {
    $row = mysqli_fetch_array($result);
    if($row[2] == $select) {
        echo 'Welcome, '.$user.'.';
        if($select == 'Admin') {
            echo "<br><br> Go to   <a href='Admin_Page.php'> Admin Page </a>";
        }
        else if($select == 'Buyer') {
            echo "<br><br> Go to   <a href='Buyer_Page.php'> Buyer Page </a>";
        }
        else {
            echo "<br><br> Go to   <a href='Seller_Page.php'> Seller Page </a>";
        }
    }
	else {
        echo "Sorry, the usertype is wrong!";
        echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
    }
} else {
	echo 'Opps! Your username '.$user.' or password '.$pwd.' is incorrect!';
    echo '<br>You need to register or login again!';
    echo "<br><br> Go to   <a href='Register_Page.php'> Register Page </a>";
    echo "<br><br> Go back to   <a href='Login_Page.php'> Login Page </a>";
}

?>