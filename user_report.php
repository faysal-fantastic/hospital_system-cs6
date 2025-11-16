<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Report</title>
    <?php
    include "library/head.php";
    include "library/conn.php";
    $id = $_GET['idd'];
    ?>
    <style>
        body {
            background-color: grey;
        }

        .container {
            background-color: white;
            height: 900px;
        }

        .header img {
            width: 100%;
            height: 400px;

        }

        .container h1 {
            font-family: sans-serif;

            color: blue;
            font-weight: bold;

        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="header">
                <img src="images/report.jpeg" alt="">
            </div>

            <div class="row mt-4">
                <div class="col-10">
                    <h1>User Report</h1>
                </div>
                <div class="col-2">
                    <a class="btn btn-primary" href="javascript:window.print();"><i class="bi bi-printer me-2"></i> Print</a>
                </div>
            </div>
            <table class="table table-bordered">
                <tr>
                    <th>Serial</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>User Type</th>
                    <th>Date</th>
                </tr>
                <tbody>
                    <?php

                    $sql = mysqli_query($conn, "SELECT * FROM users where user_id='$id'");
                    while ($row = mysqli_fetch_array($sql)) { ?>
                        <tr>
                            <td><?php echo $row[0]; ?></td>
                            <td><?php echo $row[1]; ?></td>
                            <td><?php echo $row[2]; ?></td>
                            <td><?php echo $row[3]; ?></td>
                            <td><?php echo $row[4]; ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>
    </div>
</body>

</html>