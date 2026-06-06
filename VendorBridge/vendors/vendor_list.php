<?php

session_start();

include("../includes/auth_check.php");
include("../includes/role_check.php");

checkRole([
    'admin',
    'manager',
    'procurement'
]);

include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../auth/login.php");
    exit();
}

$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "
    SELECT *
    FROM vendors
    WHERE company_name LIKE '%$search%'
    OR category LIKE '%$search%'
    ";
}
else
{
    $sql = "SELECT * FROM vendors";
}

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Vendor Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main">

<?php include("../includes/header.php"); ?>

<div class="content">

<div class="d-flex justify-content-between mb-3">

<h2>Vendor Management</h2>

<a href="add_vendor.php" class="btn btn-primary">
Add Vendor
</a>

</div>

<form method="GET">

<div class="input-group mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Vendor">

<button class="btn btn-dark">
Search
</button>

</div>

</form>

<div class="card p-3">

<table class="table table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Company</th>
<th>Category</th>
<th>GST</th>
<th>Email</th>
<th>Rating</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['vendor_id'] ?></td>

<td><?= $row['company_name'] ?></td>

<td><?= $row['category'] ?></td>

<td><?= $row['gst_no'] ?></td>

<td><?= $row['email'] ?></td>

<td>⭐ <?= $row['rating'] ?></td>

<td>

<?php
if($row['status']=="Active")
{
    echo "<span class='badge bg-success'>Active</span>";
}
else
{
    echo "<span class='badge bg-danger'>Inactive</span>";
}
?>

</td>

<td>

<a
href="edit_vendor.php?id=<?= $row['vendor_id'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_vendor.php?id=<?= $row['vendor_id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Vendor?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include("../includes/footer.php"); ?>

</div>

</body>
</html>