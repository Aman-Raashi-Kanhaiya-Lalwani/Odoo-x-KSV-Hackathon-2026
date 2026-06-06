<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

?>

<div class="topbar">

<div class="d-flex justify-content-between align-items-center">

<div>

<h5 class="mb-0">
VendorBridge ERP
</h5>

</div>

<div>

Welcome,

<strong>

<?= ucfirst($_SESSION['role']) ?>

</strong>

</div>

</div>

</div>