<?php

include("../config/db.php");

$id = $_GET['id'];

$data =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM vendors WHERE vendor_id=$id"
)
);

if(isset($_POST['update']))
{
    $company = $_POST['company_name'];
    $category = $_POST['category'];
    $gst = $_POST['gst_no'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $rating = $_POST['rating'];
    $status = $_POST['status'];

    mysqli_query($conn,"
    UPDATE vendors
    SET
    company_name='$company',
    category='$category',
    gst_no='$gst',
    email='$email',
    phone='$phone',
    address='$address',
    rating='$rating',
    status='$status'
    WHERE vendor_id=$id
    ");

    header("Location: vendor_list.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Vendor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h2>Edit Vendor</h2>

<form method="POST">

<input
class="form-control mb-3"
name="company_name"
value="<?= $data['company_name'] ?>">

<input
class="form-control mb-3"
name="category"
value="<?= $data['category'] ?>">

<input
class="form-control mb-3"
name="gst_no"
value="<?= $data['gst_no'] ?>">

<input
class="form-control mb-3"
name="email"
value="<?= $data['email'] ?>">

<input
class="form-control mb-3"
name="phone"
value="<?= $data['phone'] ?>">

<textarea
class="form-control mb-3"
name="address"><?= $data['address'] ?></textarea>

<input
class="form-control mb-3"
name="rating"
value="<?= $data['rating'] ?>">

<select
class="form-control mb-3"
name="status">

<option <?= $data['status']=="Active"?"selected":"" ?>>
Active
</option>

<option <?= $data['status']=="Inactive"?"selected":"" ?>>
Inactive
</option>

</select>

<button
class="btn btn-primary"
name="update">

Update Vendor

</button>

</form>

</div>

</div>

</body>

</html>