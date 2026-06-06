<?php

include("../includes/auth_check.php");
include("../includes/role_check.php");

checkRole([
    'admin',
    'manager',
    'procurement'
]);

include("../config/db.php");

$rfqId = $_GET['id'];

if(isset($_POST['update']))
{
    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE rfqs
        SET status='$status'
        WHERE rfq_id='$rfqId'"
    );

    $userId = $_SESSION['user_id'];

    mysqli_query(
        $conn,
        "INSERT INTO activity_logs
        (user_id,activity)

        VALUES

        (
        '$userId',
        'Updated RFQ #$rfqId status to $status'
        )"
    );

    header("Location: rfq_list.php");
    exit();
}

$rfq = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT *
         FROM rfqs
         WHERE rfq_id='$rfqId'"
    )
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Update RFQ Status</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<?php include("../includes/sidebar.php"); ?>

<div class="main">

<?php include("../includes/header.php"); ?>

<div class="content">

<div class="card p-4">

<h2>Update RFQ Status</h2>

<hr>

<p>

<b>RFQ:</b>

<?= $rfq['title']; ?>

</p>

<form method="POST">

<select
class="form-control mb-3"
name="status">

<option
<?= ($rfq['status']=='Open')?'selected':'' ?>>
Open
</option>

<option
<?= ($rfq['status']=='Vendor Assigned')?'selected':'' ?>>
Vendor Assigned
</option>

<option
<?= ($rfq['status']=='Quotation Received')?'selected':'' ?>>
Quotation Received
</option>

<option
<?= ($rfq['status']=='Under Review')?'selected':'' ?>>
Under Review
</option>

<option
<?= ($rfq['status']=='Approved')?'selected':'' ?>>
Approved
</option>

<option
<?= ($rfq['status']=='Rejected')?'selected':'' ?>>
Rejected
</option>

<option
<?= ($rfq['status']=='Closed')?'selected':'' ?>>
Closed
</option>

</select>

<button
class="btn btn-primary"
name="update">

Update Status

</button>

<a
href="rfq_list.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>