<?php
include("../config/db.php");

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = $_POST['role'];

    $sql = "INSERT INTO users
    (fullname,email,password,role)
    VALUES
    ('$fullname','$email','$password','$role')";

    mysqli_query($conn,$sql);

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h2>VendorBridge Registration</h2>

<form method="POST">

<input
class="form-control mb-3"
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
class="form-control mb-3"
type="email"
name="email"
placeholder="Email"
required>

<input
class="form-control mb-3"
type="password"
name="password"
placeholder="Password"
required>

<select
class="form-control mb-3"
name="role">

<option value="admin">Admin</option>
<option value="manager">Manager</option>
<option value="procurement">Procurement Officer</option>
<option value="vendor">Vendor</option>

</select>

<button
class="btn btn-primary"
name="register">

Register

</button>

</form>

</div>

</div>

</body>
</html>