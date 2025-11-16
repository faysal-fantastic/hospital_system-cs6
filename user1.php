<?php
$conn = mysqli_connect("localhost", "root", "", "fowzi_hospital_db");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fowzi_hospital</title>
</head>

<body>
    <form action="" method="POST">
        <label for="">username</label>
        <input type="text" name="username" placeholder="username" required>
        <label for="">password</label>
        <input type="password" name="password" placeholder="password" required>
        <label for="">Date</label>
        <input type="date" name="date" required>
        <button type="submit" name="btnregister">Register</button>

    </form>
    <?php
    if (isset($_POST["btnregister"])) {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $date = $_POST["date"];

        $insert = mysqli_query($conn, "INSERT INTO users VALUES(null, '$username', '$password', '$date')");

        echo "inserted successfully";
    }

    ?>
</body>

</html>