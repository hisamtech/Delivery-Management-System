<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

include "config.php";

$user = $_SESSION['user'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Delivery Management System</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>
            <h1>Delivery Management System</h1>
            <p>Welcome back, <?php echo ucfirst($user); ?></p>
        </div>

        <div class="user-box">

            <span class="role">
                <?php echo ucfirst($role); ?>
            </span>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

    <!-- NAVIGATION -->

    <div class="nav-tabs">

        <button class="nav-tab active-tab"
        onclick="showSection('overview', this)">
        Dashboard
        </button>

        <?php if($role == 'admin' || $role == 'dispatcher'){ ?>

        <button class="nav-tab"
        onclick="showSection('deliveries', this)">
        Packages
        </button>

        <?php } ?>

        <?php if($role == 'admin'){ ?>

        <button class="nav-tab"
        onclick="showSection('drivers', this)">
        Drivers
        </button>

        <?php } ?>

        <?php if($role == 'admin' || $role == 'manager'){ ?>

        <button class="nav-tab"
        onclick="showSection('reports', this)">
        Reports
        </button>

        <?php } ?>

        <?php if($role == 'admin'){ ?>

        <button class="nav-tab"
        onclick="showSection('users', this)">
        Users
        </button>

        <?php } ?>

        <?php if($role == 'rider'){ ?>

        <button class="nav-tab"
        onclick="showSection('tracking', this)">
        Delivery Tracking
        </button>

        <?php } ?>

    </div>

    <!-- DASHBOARD -->

    <div id="overview" class="content-section active">

        <h2>Dashboard Overview</h2>

        <div class="stats-grid">

            <?php

            $total = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM deliveries"))[0];

            $pending = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM deliveries
            WHERE status='Pending'"))[0];

            $transit = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM deliveries
            WHERE status='In Transit'"))[0];

            $delivered = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM deliveries
            WHERE status='Delivered'"))[0];

            $failed = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM deliveries
            WHERE status='Failed Delivery'"))[0];

            $driversCount = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM drivers"))[0];

            ?>

            <div class="stats-grid">

                <div class="stat-card">
                    <h3>Total Deliveries</h3>
                    <div class="number"><?php echo $total; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Pending</h3>
                    <div class="number"><?php echo $pending; ?></div>
                </div>

                <div class="stat-card">
                    <h3>In Transit</h3>
                    <div class="number"><?php echo $transit; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Delivered</h3>
                    <div class="number"><?php echo $delivered; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Failed Deliveries</h3>
                    <div class="number"><?php echo $failed; ?></div>
                </div>

                <div class="stat-card">
                    <h3>Active Drivers</h3>
                    <div class="number"><?php echo $driversCount; ?></div>
                </div>

            </div>

        </div>

    </div>

    <!-- PACKAGE MANAGEMENT -->

    <div id="deliveries" class="content-section">

        <div class="section-header">

            <h2>Package Management</h2>

            <button class="btn btn-success"
            onclick="document.getElementById('addDeliveryModal').style.display='flex'">
            Add Package
            </button>

        </div>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Package ID</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Receiver</th>
                        <th>Contact</th>
                        <th>Driver</th>
                        <th>Status</th>
                        <th>Schedule</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $deliveries = mysqli_query($conn,

                "SELECT deliveries.*, drivers.name AS driver_name
                FROM deliveries
                LEFT JOIN drivers
                ON deliveries.driver_id = drivers.id
                ORDER BY deliveries.id DESC");

                while($d = mysqli_fetch_assoc($deliveries)){

                ?>

                <tr>

                    <td><?php echo $d['tracking_number']; ?></td>
                    <td><?php echo $d['customer_name']; ?></td>
                    <td><?php echo $d['address']; ?></td>
                    <td><?php echo $d['receiver_name']; ?></td>
                    <td><?php echo $d['contact_number']; ?></td>
                    <td><?php echo $d['driver_name']; ?></td>

                    <td>
                        <span class="badge">
                            <?php echo $d['status']; ?>
                        </span>
                    </td>

                    <td><?php echo $d['delivery_date']; ?></td>

                    <td>

                        <a class="btn btn-success btn-small"
                        href="actions/update_delivery.php?id=<?php echo $d['id']; ?>">
                        Update
                        </a>

                        <a class="btn btn-danger btn-small"
                        href="actions/delete_delivery.php?id=<?php echo $d['id']; ?>">
                        Delete
                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- DRIVER MANAGEMENT -->

    <div id="drivers" class="content-section">

        <div class="section-header">

            <h2>Driver Management</h2>

            <button class="btn btn-success"
            onclick="document.getElementById('addDriverModal').style.display='flex'">
            Add Driver
            </button>

        </div>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Driver ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $drivers = mysqli_query($conn,
                "SELECT * FROM drivers ORDER BY id DESC");

                while($r = mysqli_fetch_assoc($drivers)){

                ?>

                <tr>

                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo $r['name']; ?></td>
                    <td><?php echo $r['phone']; ?></td>
                    <td><?php echo $r['vehicle']; ?></td>
                    <td><?php echo $r['status']; ?></td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- REPORTS -->

    <div id="reports" class="content-section">

        <h2>Delivery Reports</h2>

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Package ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Delivery Time</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $reports = mysqli_query($conn,
                "SELECT * FROM deliveries");

                while($r = mysqli_fetch_assoc($reports)){

                ?>

                <tr>

                    <td><?php echo $r['tracking_number']; ?></td>
                    <td><?php echo $r['customer_name']; ?></td>
                    <td><?php echo $r['status']; ?></td>
                    <td><?php echo $r['delivery_time']; ?></td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- USERS -->

<div id="users" class="content-section">

    <div class="section-header">

        <h2>User Management</h2>

        <button class="btn btn-success"
        onclick="document.getElementById('addUserModal').style.display='flex'">
        Add User
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $users = mysqli_query($conn,
            "SELECT * FROM users ORDER BY id DESC");

            while($u = mysqli_fetch_assoc($users)){

            ?>

            <tr>

                <td><?php echo $u['id']; ?></td>

                <td><?php echo $u['username']; ?></td>

                <td><?php echo ucfirst($u['role']); ?></td>

                <td><?php echo ucfirst($u['status']); ?></td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<!-- ADD PACKAGE MODAL -->

<div class="modal" id="addDeliveryModal">

    <div class="modal-content">

        <span class="close"
        onclick="document.getElementById('addDeliveryModal').style.display='none'">
        &times;
        </span>

        <h2>Add Package</h2>

        <form action="actions/add_delivery.php" method="POST">

            <div class="form-group">
                <label>Package ID</label>
                <input type="text" name="tracking_number" required>
            </div>

            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required></textarea>
            </div>

            <div class="form-group">
                <label>Receiver Name</label>
                <input type="text" name="receiver_name" required>
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" required>
            </div>

            <div class="form-group">

                <label>Assign Driver</label>

                <select name="driver_id" required>

                    <?php

                    $driverQuery = mysqli_query($conn,
                    "SELECT * FROM drivers");

                    while($driver = mysqli_fetch_assoc($driverQuery)){

                    ?>

                    <option value="<?php echo $driver['id']; ?>">
                        <?php echo $driver['name']; ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status">

                    <option value="Pending">Pending</option>
                    <option value="Assigned">Assigned</option>
                    <option value="Picked Up">Picked Up</option>
                    <option value="In Transit">In Transit</option>
                    <option value="Out for Delivery">Out for Delivery</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Failed Delivery">Failed Delivery</option>

                </select>

            </div>

            <div class="form-group">
                <label>Schedule</label>
                <input type="date" name="delivery_date" required>
            </div>

            <button type="submit"
            class="btn btn-success">
            Save Package
            </button>

        </form>

    </div>

</div>

<!-- ADD DRIVER MODAL -->

<div class="modal" id="addDriverModal">

    <div class="modal-content">

        <span class="close"
        onclick="document.getElementById('addDriverModal').style.display='none'">
        &times;
        </span>

        <h2>Add Driver</h2>

        <form action="actions/add_driver.php" method="POST">

            <div class="form-group">
                <label>Driver Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Vehicle</label>
                <input type="text" name="vehicle" required>
            </div>

            <button type="submit"
            class="btn btn-success">
            Save Driver
            </button>

        </form>

    </div>

</div>

<!-- ADD USER MODAL -->

<div class="modal" id="addUserModal">

    <div class="modal-content">

        <span class="close"
        onclick="document.getElementById('addUserModal').style.display='none'">
        &times;
        </span>

        <h2>Add User</h2>

        <form action="actions/add_user.php" method="POST">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">

                <label>Role</label>

                <select name="role" required>

                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="dispatcher">Dispatcher</option>
                    <option value="rider">Rider</option>
                    <option value="manager">Manager</option>

                </select>

            </div>

            <button type="submit"
            class="btn btn-success">
            Save User
            </button>

        </form>

    </div>

</div>

<script>

function showSection(id, element){

    document.querySelectorAll('.content-section')
    .forEach(section => {
        section.classList.remove('active');
    });

    document.querySelectorAll('.nav-tab')
    .forEach(tab => {
        tab.classList.remove('active-tab');
    });

    document.getElementById(id)
    .classList.add('active');

    element.classList.add('active-tab');
}

window.onclick = function(event){

    let deliveryModal =
    document.getElementById('addDeliveryModal');

    let driverModal =
    document.getElementById('addDriverModal');

    let userModal =
    document.getElementById('addUserModal');

    if(event.target == deliveryModal){
        deliveryModal.style.display = "none";
    }

    if(event.target == driverModal){
        driverModal.style.display = "none";
    }

    if(event.target == userModal){
        userModal.style.display = "none";
    }

}

</script>

</body>
</html>