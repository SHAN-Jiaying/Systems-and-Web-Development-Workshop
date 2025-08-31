<?php

// Compare the username and password with values stored in database.

//include the DB connect file
include "Connect_Page.php";  

//prepare sql
$usr	= $_POST["usr"];	// username from register form
$pwd	= $_POST["pwd"];	// userpassword	from register form
$select = $_POST["select"]; // usertype from register form
$sql = "SELECT username, password FROM membership WHERE username='$usr'";

//query
$result = mysqli_query($conn, $sql);

//if the query returns some record, that means ID and name are in the DB.
if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_array($result);
	if($row[0] == $usr){
        echo "Username ".$usr." has been registered!!!";
        echo "<br><br> Go to   <a href='Register_Page.php'> Register Page </a>";
    }
}
else{
	$sql = "INSERT INTO membership (username, password, usertype) VALUES ('$usr', '$pwd', '$select')";

    $result = mysqli_query($conn, $sql);

    if($result>0){
        echo "Username ".$usr." with Usertype ".$select." successfully registered.";
        echo "<br><br> Go to   <a href='Login_Page.php'> Login Page </a>";
    }else{
        echo "<script> alert('insert failed.') </script> ";
    }
}

?>