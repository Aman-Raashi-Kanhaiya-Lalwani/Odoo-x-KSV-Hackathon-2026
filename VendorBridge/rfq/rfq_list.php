<?php

include("../includes/auth_check.php");
include("../config/db.php");

$result=
mysqli_query(
$conn,
"SELECT * FROM rfqs
ORDER BY rfq_id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>RFQ List</title>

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

<div class="d-flex justify-content-between mb-3">

<h2>RFQs</h2>

<a href="create_rfq.php"
class="btn btn-primary">

Create RFQ

</a>

</div>

<div class="card p-3">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Department</th>
<th>Budget</th>
<th>Priority</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['rfq_id'] ?></td>

<td><?= $row['title'] ?></td>

<td><?= $row['department'] ?></td>

<td>₹<?= $row['estimated_budget'] ?></td>

<td>

<?php

switch($row['priority'])
{
case 'Critical':
echo "<span class='badge bg-danger'>Critical</span>";
break;

case 'High':
echo "<span class='badge bg-warning'>High</span>";
break;

case 'Medium':
echo "<span class='badge bg-info'>Medium</span>";
break;

default:
echo "<span class='badge bg-success'>Low</span>";
}

?>

</td>

<td><?= $row['status'] ?></td>

<td>

<a
href="view_rfq.php?id=<?= $row['rfq_id'] ?>"
class="btn btn-info btn-sm">

View

</a>

<a
href="assign_vendor.php?id=<?= $row['rfq_id'] ?>"
class="btn btn-success btn-sm">

Assign Vendor

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>