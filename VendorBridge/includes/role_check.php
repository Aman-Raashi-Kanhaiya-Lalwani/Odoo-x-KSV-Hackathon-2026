<?php

function checkRole($allowedRoles)
{
    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }

    if(!isset($_SESSION['role']))
    {
        header("Location: /VendorBridge/auth/login.php");
        exit();
    }

    if(!in_array($_SESSION['role'], $allowedRoles))
    {
        die("
        <h2 style='color:red;text-align:center;margin-top:50px'>
        Access Denied
        </h2>
        ");
    }
}
?>