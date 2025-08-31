<?php
include 'Connect_Page.php';

if (isset($_GET['pid'])) {
    $fruitId = $_GET['pid'];

    // Delete the fruit from the database
    $deleteSql = "UPDATE shoppingCart SET amount=0 WHERE pid = $fruitId";
    $result = mysqli_query($conn, $deleteSql);

    if ($result) {
        // Redirect back to the admin page after successful deletion
        header("Location: Shopping_Cart_Page.php");
        exit();
    } else {
        echo "Failed to delete the fruit. Please try again.";
    }
} else {
    echo "Invalid fruit ID.";
}
?>