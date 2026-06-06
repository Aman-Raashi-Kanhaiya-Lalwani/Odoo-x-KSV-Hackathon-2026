<?php
session_start();

include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: auth/login.php");
    exit();
}

$totalVendors =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM vendors")
);
?>

<!DOCTYPE html>
<html>

<head>

<title>VendorBridge ERP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php include("includes/sidebar.php"); ?>

<div class="main">

<?php include("includes/header.php"); ?>

<div class="content">

<div class="row">

<div class="col-md-3">
<div class="card-box card1">
<h2><?= $totalVendors ?></h2>
<p>Total Vendors</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box card2">
<h2>0</h2>
<p>RFQs</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box card3">
<h2>0</h2>
<p>Approvals</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box card4">
<h2>0</h2>
<p>Invoices</p>
</div>
</div>

</div>

<div class="card p-4 mt-4">

<h4>Procurement Analytics</h4>

<canvas id="chart"></canvas>

</div>

</div>

<?php include("includes/footer.php"); ?>

</div>

<script>

const ctx = document.getElementById('chart');

new Chart(ctx,{

type:'bar',

data:{

labels:[
'Jan',
'Feb',
'Mar',
'Apr',
'May'
],

datasets:[{

label:'Procurement Spend',

data:[
10000,
25000,
18000,
32000,
29000
]

}]

}

});

</script>

</body>
</html>