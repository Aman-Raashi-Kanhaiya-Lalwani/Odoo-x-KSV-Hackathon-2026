<?php

include("../includes/auth_check.php");
include("../includes/role_check.php");
checkRole(['admin','procurement']);

include("../config/db.php");

if(isset($_POST['save']))
{
    $title=$_POST['title'];
    $description=$_POST['description'];
    $quantity=$_POST['quantity'];
    $department=$_POST['department'];
    $budget=$_POST['estimated_budget'];
    $deadline=$_POST['deadline'];
    $priority=$_POST['priority'];

    $fileName="";

    if(!empty($_FILES['attachment']['name']))
    {
        $fileName=time()."_".$_FILES['attachment']['name'];

        move_uploaded_file(
            $_FILES['attachment']['tmp_name'],
            "../uploads/rfqs/".$fileName
        );
    }

    $user=$_SESSION['user_id'];

    mysqli_query(
    $conn,
    "INSERT INTO rfqs
    (
    title,
    description,
    quantity,
    department,
    estimated_budget,
    deadline,
    priority,
    attachment,
    created_by
    )
    VALUES
    (
    '$title',
    '$description',
    '$quantity',
    '$department',
    '$budget',
    '$deadline',
    '$priority',
    '$fileName',
    '$user'
    )");

    header("Location: rfq_list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create RFQ</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main">

<?php include("../includes/header.php"); ?>

<div class="content">

<div class="card p-4">

<h2>Create RFQ</h2>

<form method="POST"
enctype="multipart/form-data">

<input
class="form-control mb-3"
name="title"
placeholder="RFQ Title"
required>

<textarea
class="form-control mb-3"
name="description"
placeholder="Description">
</textarea>

<input
type="number"
class="form-control mb-3"
name="quantity"
placeholder="Quantity">

<input
class="form-control mb-3"
name="department"
placeholder="Department">

<input
type="number"
step="0.01"
class="form-control mb-3"
name="estimated_budget"
placeholder="Estimated Budget">

<input
type="date"
class="form-control mb-3"
name="deadline">

<select
class="form-control mb-3"
name="priority">

<option>Low</option>
<option selected>Medium</option>
<option>High</option>
<option>Critical</option>

</select>

<input
type="file"
class="form-control mb-3"
name="attachment">

<button
class="btn btn-primary"
name="save">

Create RFQ

</button>

</form>

</div>

</div>

</div>

</body>
</html>