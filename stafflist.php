<?php
include "library/conn.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'library/head.php'; ?>
</head>

<body class="app sidebar-mini">
    <!-- Navbar-->
    <?php include 'library/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php require 'library/sidebar.php'; ?>
    <main class="app-content">
        <div class="app-title">
            <div>
                <h1><i class="bi bi-speedometer"></i> Dashboard</h1>
                <p>A free and open source Bootstrap 5 admin template</p>
            </div>
            <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="bi bi-house-door fs-6"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="tile">
                    <div class="tile-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="sampleTable">
                                <thead>
                                    <tr>
                                        <th>Serial</th>
                                        <th>Staff Name</th>
                                        <th>Tell</th>
                                        <th>Address</th>
                                        <th>Email</th>
                                        <th>Department Name</th>
                                        <th>Salary</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($_POST['btnupdate'])) {
                                        $sn = mysqli_real_escape_string($conn, $_POST['staffname']);
                                        $te = mysqli_real_escape_string($conn, $_POST['tell']);
                                        $ad = mysqli_real_escape_string($conn, $_POST['address']);
                                        $em = mysqli_real_escape_string($conn, $_POST['email']);
                                        $de = mysqli_real_escape_string($conn, $_POST['ddldeptname']);
                                        $sa = mysqli_real_escape_string($conn, $_POST['salary']);
                                        $da = mysqli_real_escape_string($conn, $_POST['date']);
                                        $edit = mysqli_query($conn, "UPDATE staff SET staffname='$sn', tell='$te', address='$ad',email='$em',ddldeptname='$de',salary='$sa',date='$da' where staff_id='$id'");
                                        echo "<h1 class='btn btn-success'>Updated Success</h1>";
                                    }




                                    ?>
                                    <?php
                                    if (isset($_GET['idd'])) {
                                        $id = $_GET['idd'];
                                        $del = mysqli_query($conn, "DELETE FROM staff WHERE staff_id='$id'");
                                        echo "<h1 class='btn btn-danger'>Deleted Success</h1>";
                                    }
                                    $sql = mysqli_query($conn, "SELECT * FROM staff");
                                    while ($row = mysqli_fetch_array($sql)) { ?>
                                        <tr>
                                            <td><?php echo $row[0]; ?></td>
                                            <td><?php echo $row[1]; ?></td>
                                            <td><?php echo $row[2]; ?></td>
                                            <td><?php echo $row[3]; ?></td>
                                            <td><?php echo $row[4]; ?></td>
                                            <td><?php echo $row[5]; ?></td>
                                            <td><?php echo $row[6]; ?></td>
                                            <td><?php echo $row[7]; ?></td>

                                            <td>
                                                <a href="staff_edit.php?idd=<?php echo $row[0]; ?>" class="fa fa-edit btn btn-success">Edit</a>
                                                <a href="stafflist.php?idd=<?php echo $row[0]; ?>" class="fa fa-edit btn btn-danger"
                                                    onclick="return confirm('mahubtaa inaad tireysid xogtaan!!')">Del</a>
                                                <a href="staff_report.php?idd=<?php echo $row[0]; ?>" class="fa fa-edit btn btn-info" target="_blank">Print</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </main>
    <?php include 'library/script.php'; ?>
</body>

</html>