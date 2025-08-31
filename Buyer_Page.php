<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        h1 {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }

        table {
            margin: auto;
        }

        td {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            font-size: 20px;
        }

        img {
            width: 200px;
            height: 200px;
        }

        #select {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin-left: 600px;
            color: grey;
        }

        #num {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin-left: 600px;
            color: grey;
        }

        #sub {
            border-color: lightgray;
            width: 200px;
            height: 30px;
            margin-left: 600px;
            background-color: rgb(8, 122, 128);
            color: white;
        }
    </style>
</head>
<body>
    <h1>Buyer Page</h1>

<?php
    include "Connect_Page.php";

    $sql = "SELECT fruit FROM fruit";
    $result = mysqli_query($conn,$sql);
    if (mysqli_num_rows($result) > 0){
        $num = 0;
        echo "<table border='1'>";
        echo "<tr>";
        while ($row=mysqli_fetch_array($result)) {
            echo "<td>".$row['fruit']."</td>";
            $num++;
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT fruit FROM fruit";
        $result = mysqli_query($conn,$sql);
        while ($row=mysqli_fetch_array($result)) {
            echo "<td><img src='$row[0].jpeg' /></td>";
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT price FROM fruit";
        $result = mysqli_query($conn,$sql);
        while ($row=mysqli_fetch_array($result)) {
            echo "<td>".$row['price']."RMB/kg</td>";
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT amount FROM fruit";
        $result = mysqli_query($conn,$sql);
        while ($row=mysqli_fetch_array($result)) {
            echo "<td>".$row['amount']."kg</td>";
        }
        echo "</tr>";
        echo "<form action='Shopping_Cart_Page.php' method='POST'>";
        echo "<tr>";
        $sql = "SELECT fruit FROM fruit";
        $result = mysqli_query($conn,$sql);
        while ($row=mysqli_fetch_array($result)) {
            echo "<td><input type='number' value='0' name='$row[0]'></td>";
        }
        echo "</table>";
        //$sql = "SELECT fruit FROM fruit";
        //$result = mysqli_query($conn,$sql);
        //echo "<form action='Shopping_Cart_Page.php' method='POST'>";
        /*echo "<br><br><select name='select' id='select'>";
        while ($row=mysqli_fetch_array($result)) {
            echo "<option value='$row[0]'>".$row['fruit']."</option>";
        }
        echo "</select>";*/
    }else
        echo "0 results";
?>

        <!--<br><br><input type="text" placeholder="Amount" id="num" name="num" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>-->
        <br><br><input type="submit" value="Shopping Cart" id="sub">
    </form>
    <form action="Bargain_Page.php">
    <br><br><input type="submit" value="Buy" id="sub">
    </form>
</body>
</html>