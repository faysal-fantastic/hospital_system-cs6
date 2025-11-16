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
            <div class="col-2"></div>
            <div class="col-md-8">
                <div class="tile">
                    <h3 class="tile-title">Patients Registration Form</h3>
                    <div class="tile-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Patient Name</label>
                                <input class="form-control" type="text" name="pname" placeholder="Patient Name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tell</label>
                                <input class="form-control" type="number" name="tell" placeholder="Tell" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input class="form-control" type="text" name="address" placeholder="Address" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input class="form-control" type="number" name="age" placeholder="Age" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Doctor Name</label>
                                <select class="form-control" name="dname">
                                    <option>Select Doctor Name</option>
                                    <?php
                                    $sql = mysqli_query($conn, "SELECT d.doctor_id, s.staff_name FROM doctor d
                                     JOIN staff s ON s.staff_id=d.staff_id ");
                                    while ($row = mysqli_fetch_array($sql)) {
                                        echo "<option value='$row[0]'>$row[1]</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fee Amount</label>
                                <input class="form-control" type="number" name="feeamount" placeholder="Fee Amount" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input class="form-control" type="date" name="date" value="<?php echo date("Y-m-d") ?>">
                            </div>
                    </div>
                    <div class="tile-footer">
                        <button class="btn btn-primary" type="submit" name="btnregister"><i class="bi bi-check-circle-fill me-2"></i>Register</button>
                    </div>
                    </form>
                    <?php
                    if (isset($_POST['btnregister'])) {
                        $pn = mysqli_real_escape_string($conn, $_POST['pname']);
                        $te = mysqli_real_escape_string($conn, $_POST['tell']);
                        $ad = mysqli_real_escape_string($conn, $_POST['address']);
                        $ag = mysqli_real_escape_string($conn, $_POST['age']);
                        $dn = mysqli_real_escape_string($conn, $_POST['dname']);
                        $fa = mysqli_real_escape_string($conn, $_POST['feeamount']);
                        $da = mysqli_real_escape_string($conn, $_POST['date']);

                        $insert = mysqli_query($conn, "INSERT INTO patients Values(null,'$pn','$te','$ad','$ag','$dn','$fa','$da')");
                        echo "<h1 class='btn btn-success'>Inserted Success</h1>";
                    }




                    ?>
                </div>
            </div>


        </div>

    </main>
    <?php include 'library/script.php'; ?>
</body>

</html>