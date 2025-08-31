<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }

        h2 {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }

        div {
          position: absolute;
          top: 150%;
          left: 50%;
          transform: translate(-50%, -50%);
        }

        table {
            margin: 50px auto;
            border-collapse: collapse;
            width: 80%;
            max-width: 800px;
            background-color: white;
            box-shadow: 0px 0px 5px 0px rgba(0,0,0,0.15);
        }

        td {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            font-size: 20px;
        }

        img {
            width: 100%;
            max-width: 200px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        #select {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin: 0 auto;
            color: grey;
            display: block;
            margin-bottom: 20px;
            font-family: 'Open Sans', sans-serif;
            font-size: 16px;
            outline: none;
        }

        input[type=text] {
            border: none;
            border-bottom: 1px solid gray;
            width: 100%;
            height: 30px;
            margin-bottom: 20px;
            color: #333;
            font-family: 'Open Sans', sans-serif;
            font-size: 16px;
            outline: none;
        }

        input[type=submit] {
            border: none;
            width: 100%;
            height: 40px;
            margin-bottom: 20px;
            background-color: rgb(8, 122, 128);
            color: white;
            font-family: 'Open Sans', sans-serif;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
        }

        input[type=submit]:hover {
            background-color: rgb(6, 96, 100);
        }

    </style>
</head>
<body>
    <h1>Admin Page</h1>
    <?php
    include "Connect_Page.php";   // connect to the database 

    $sql = "SELECT cashFlow FROM cash";    // link to the cash form to get the current cashflow
    $result = $conn->query($sql);  
    $row = $result->fetch_assoc();
    echo "<h2>Cash Flow: ".$row["cashFlow"]."RMB</h2>";    // print out the current cash that have

    $sql = "SELECT fruit FROM fruit";      // to get the fruit name from the database
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        $num = 0;
        echo "<table border='1'>";
        echo "<tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<td>".$row['fruit']."</td>";         //  use loop and array to print out the names of the fruit 
            $num++;
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT fruit FROM fruit";     // to get the fruit image from the file using the database as a connector
        $result = $conn->query($sql);
        while ($row = $result->fetch_array()) {
            echo "<td><img src='$row[0].jpeg' /></td>";   // use loop and array to get the image
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT price FROM fruit";  // to get the buyer's price of the fruit
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {  
            echo "<td>".$row['price']."RMB/kg(for buyer)</td>";     // use loop and array to get the buyer's price of the fruit
        }
        echo "</tr>";    
        echo "<tr>";
        $sql = "SELECT sellerprice FROM fruit";   // to get the seller's price of the fruit
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {       
            echo "<td>".$row['sellerprice']."RMB/kg(for seller)</td>";    // use loop and the array to get the seller's price of the fruit
        }
        echo "</tr>";
        echo "<tr>";
        $sql = "SELECT amount FROM fruit";    // to get the amount of the fruit
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<td>".$row['amount']."kg</td>";    // use loop and the array to get the amount of the fruit
        }
        echo "</tr>";
        echo "</table>";
        $sql = "SELECT fruit FROM fruit";     // ro complete the seletor using the database as a connector
        $result = $conn->query($sql);
        echo "<form action='Edit_Page.php' method='POST'>";    //   print the action page to get the choice that have been selected
        echo "<div><select name='select' id='select'><option selected disabled>Select a fruit...</option></div>";    // print the selector's title 
        while ($row = $result->fetch_array()) {
            echo "<option value='$row[0]'>".$row['fruit']."</option>";   // print the selector's options
        }
        echo "</select>";
    }else
        echo "0 results";
?>
            <br><br><input type="text" placeholder="Price for buyer" name="buyer_prize" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>
            <input type="text" placeholder="Price for seller" name="seller_prize" required="required" pattern="[0-9]*" title="Please input numbers">
            <br><br><input type="text" placeholder="Amount" name="amount" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>
            <input type="submit" value="Edit" id="sub">
        </form>
        <form action="Add_Page.php" method="POST">
            <br><br><input type="text" placeholder="Fruit to add" id="add" name="add" required="required"><br><br>
            <br><br><input type="text" placeholder="Price for buyer" name="addBuyer_prize" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>
            <input type="text" placeholder="Price for seller" name="addSeller_prize" required="required" pattern="[0-9]*" title="Please input numbers">
            <br><br><input type="text" placeholder="Amount" name="addAmount" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>
            <input type="submit" value="Add" id="add_sub">
        </form>
        <form action="Delete_Page.php" method="POST">
            <br><br><input type="text" placeholder="Fruit to delete" id="del" name="del" required="required"><br><br>
            <input type="submit" value="Delete" id="del_sub">
        </form>
</body>
</html>