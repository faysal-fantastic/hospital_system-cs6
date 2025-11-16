<?php
include "library/conn.php";
$id = $_GET['idd'];
$sql = mysqli_query($conn, "select * from staff where staff_id='$id'");
$data = mysqli_fetch_array($sql);

?>`
<!DOCTYPE html>
<tml lang="en">
h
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
                    <h3 class="tile-title">Staff_Edit Registration Form</h3>
                    <div class="tile-body">
                        <form action="stafflist.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Staff Name</label>
                                <input type="hidden" name="id" value="<?php echo $data[0]; ?>">
                                <input class="form-control" type="text" name="staffname" value="<?php echo $data[1]; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tell</label>
                                <input type="hidden" name="id" value="<?php echo $data[1]; ?>">
                                <input class="form-control" type="number" name="tell" value="<?php echo $data[2]; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="hidden" name="id" value="<?php echo $data[2]; ?>">
                                <input class="form-control" type="text" name="address" value="<?php echo $data[3]; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="hidden" name="id" value="<?php echo $data[3]; ?>">
                                <input class="form-control" type="text" name="email" value="<?php echo $data[4]; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department Name</label>
                                <select name="ddldeptname" class="form-control" required>
                                    <option value="value=" <?php echo $data[4]; ?> value="<?php echo $data[5]; ?></option>
                                    <option value=" ddldeptname">laboratory</option>
                                    <option value="ddldeptname">Pharmacy</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Salary</label>
                                <input class="form-control" type="number" name="salary" value="<?php echo $data[6]; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input class="form-control" type="date" name="date" value="<?php echo $data[7]; ?>">
                            </div>

                    </div>
                    <div class="tile-footer">
                        <button class="btn btn-primary" type="submit" name="btnupdate"><i class="bi bi-check-circle-fill me-2"></i>Update</button>
                    </div>
                    </form>

                </div>
            </div>


        </div>

    </main>
    <?php include 'library/script.php'; ?>
</body>

</html>