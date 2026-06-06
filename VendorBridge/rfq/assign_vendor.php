<?php

include("../includes/auth_check.php");
include("../includes/role_check.php");

checkRole(['admin','procurement']);

include("../config/db.php");

$rfqId = $_GET['id'];

if(isset($_POST['assign']))
{
    if(isset($_POST['vendors']))
    {
        foreach($_POST['vendors'] as $vendor)
        {
            $check = mysqli_query(
                $conn,
                "SELECT *
                 FROM rfq_vendors
                 WHERE rfq_id='$rfqId'
                 AND vendor_id='$vendor'"
            );

            if(mysqli_num_rows($check) == 0)
            {
                mysqli_query(
                    $conn,
                    "INSERT INTO rfq_vendors
                    (rfq_id,vendor_id)
                    VALUES
                    ('$rfqId','$vendor')"
                );
            }
        }

        mysqli_query(
            $conn,
            "UPDATE rfqs
             SET status='Vendor Assigned'
             WHERE rfq_id='$rfqId'"
        );

        header("Location: rfq_list.php");
        exit();
    }
}

$rfq = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM rfqs WHERE rfq_id='$rfqId'"
    )
);

$vendors = mysqli_query(
    $conn,
    "SELECT *
     FROM vendors
     WHERE status='Active'"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Assign Vendors</title>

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

<h2>Assign Vendors</h2>

<hr>

<p>
<b>RFQ:</b>
<?= $rfq['title']; ?>
</p>

<p>
<b>Priority:</b>
<?= $rfq['priority']; ?>
</p>

<p>
<b>Deadline:</b>
<?= $rfq['deadline']; ?>
</p>

<form method="POST">

<h5>Select Vendors</h5>

<?php while($vendor=mysqli_fetch_assoc($vendors)){ ?>

<div class="form-check mb-2">

<input
class="form-check-input"
type="checkbox"
name="vendors[]"
value="<?= $vendor['vendor_id']; ?>">

<label class="form-check-label">

<?= $vendor['company_name']; ?>

(<?= $vendor['category']; ?>)

</label>

</div>

<?php } ?>

<button
class="btn btn-success mt-3"
name="assign">

Assign Vendors

</button>

<a
href="rfq_list.php"
class="btn btn-secondary mt-3">

Back

</a>

</form>

</div>

</div>

</div>

</body>

</html>