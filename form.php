<?php
include("connection.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Development</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <div class="center">
        <h1>Employee Data Entry Automation Software</h1>
        <form action="#" method="post" class="form">
            <input type="text" name="searchid" class="textfield" placeholder="Search ID">
            <input type="text" name="empname" class="textfield" placeholder="Employee Name">

            <select name="gender" id="" class="textfield">
                <option value="not selected">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>

            </select>
            <input type="text" name="email" class="textfield" placeholder="Email Address">
            <select name="department" id="" class="textfield">
                <option value="not selected">Select Department</option>
                <option value="it">IT</option>
                <option value="accounts">Accounts</option>
                <option value="sales">Sales</option>
                <option value="hr">HR</option>
                <option value="business development">Business Development</option>
                <option value="marketing">Marketing</option>


            </select>
            <textarea name="address" placeholder="Address"></textarea>
            <input type="submit" value="Search" class="btn" name="search">
            <input type="submit" value="Save" class="btn" style="background-color: green;" name="save">
            <input type="submit" value="Modify" class="btn" style="background-color: yellow;" name="modify">
            <input type="submit" value="Delete" class="btn" name="delete" style="background-color: orange;">
            <input type="submit" value="Clear" class="btn" name="clear" style="background-color:blue;">
            <!-- <input type="text" name="" class="textfield" placeholder="Search ID"> -->


        </form>
    </div>
</body>

</html>
<?php

if (isset($_POST['save'])) {
    $searchid = $_POST['searchid'];
    $empname = $_POST['empname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $address = $_POST['address'];
    $query = "INSERT INTO `form`(`id`,`emp_name`,`emp_gender`,`emp_email`,`emp_department`,`emp_address`) VALUES ('$searchid','$empname','$gender','$email','$department','$address')";
    $data = mysqli_query($conn, $query);

    if ($data) {
        echo "Data inserted into database";
    } else {
        echo "Failed to insert data into database";
    }
}

?>