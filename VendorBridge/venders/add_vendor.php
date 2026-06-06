<?php

include("../config/db.php");

if(isset($_POST['save']))
{
    $company = $_POST['company_name'];
    $category = $_POST['category'];
    $gst = $_POST['gst_no'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $rating = $_POST['rating'];
    $status = $_POST['status'];

    $sql="
    INSERT INTO vendors
    (
        company_name,
        category,
        gst_no,
        email,
        phone,
        address,
        rating,
        status
    )

    VALUES
    (
        '$company',
        '$category',
        '$gst',
        '$email',
        '$phone',
        '$address',
        '$rating',
        '$status'
    )
    ";

    mysqli_query($conn,$sql);

    header("Location: vendor_list.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Vendor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h2>Add Vendor</h2>

<form method="POST">

<input
class="form-control mb-3"
name="company_name"
placeholder="Company Name"
required>

<input
class="form-control mb-3"
name="category"
placeholder="Category"
required>

<input
class="form-control mb-3"
name="gst_no"
placeholder="GST Number">

<input
class="form-control mb-3"
type="email"
name="email"
placeholder="Email">

<input
class="form-control mb-3"
name="phone"
placeholder="Phone">

<textarea
class="form-control mb-3"
name="address"
placeholder="Address"></textarea>

<input
class="form-control mb-3"
type="number"
step="0.1"
min="1"
max="5"
name="rating"
placeholder="Rating">

<select
class="form-control mb-3"
name="status">

<option>Active</option>
<option>Inactive</option>

</select>

<button
class="btn btn-success"
name="save">

Save Vendor

</button>

</form>

</div>

</div>

</body>

</html>