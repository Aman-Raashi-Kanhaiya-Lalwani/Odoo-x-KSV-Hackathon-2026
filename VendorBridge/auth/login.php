<?php
session_start();

include("../config/db.php");

if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="
    SELECT *
    FROM users
    WHERE email='$email'
    ";

    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
        $row=mysqli_fetch_assoc($result);

        if(
        password_verify(
        $password,
        $row['password']
        ))
        {
            $_SESSION['user_id']=$row['id'];
            $_SESSION['role']=$row['role'];

            header(
            "Location: ../dashboard.php"
            );
        }
        else
        {
            echo "Wrong Password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h2>VendorBridge Login</h2>

<form method="POST">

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

<button
class="btn btn-success"
name="login">

Login

</button>

</form>

<a href="register.php">
Create Account
</a>

</div>

</div>

</body>

</html>