<!DOCTYPE html>
<html>
<head>
    <style>
        div {
            border-style: solid;
            border: 1;
            width: 300px;
            height: 450px;
            margin: auto auto;
        }

        h2 {
            font-family:'Times New Roman', Times, serif;
            font-weight: 700;
            text-align: center;
            margin-top: 20px;
        }

        #usr {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin-left: 20px;
            color: grey;
        }

        #pwd {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin-left: 20px;
            color: grey;
        }

        #sub {
            border-color: lightgray;
            width: 200px;
            height: 30px;
            margin-left: 50px;
            background-color: rgb(8, 122, 128);
            color: white;
        }

        #select {
            border: none;
            border-bottom: 1px solid gray;
            width: 250px;
            height: 30px;
            margin-left: 20px;
            color: grey;
        }
    </style>
</head>
<body>

<div>
    <h2>Register Page</h2><br><br><br><br>

    <form action="Check_ID.php" method="POST">
        <input type="text" placeholder="Username" id="usr" name="usr" required="required"><br><br>
        <input type="text" placeholder="Userpassword" id="pwd" name="pwd" required="required" pattern="[0-9]*" title="Please input numbers"><br><br>
        <select name="select" id="select">
            <option value="Buyer">Buyer</option>
            <option value="Seller">Seller</option>
        </select><br><br>
        <input type="submit" value="Register" id="sub">
    </form> 
</div>

</body>
</html>