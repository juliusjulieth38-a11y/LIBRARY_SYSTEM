<?php

function roleHomeUrl($role)
{
    $homes = [
        'admin' => '/library_system/admin/dashboard.php',
        'staff' => '/library_system/admin/dashboard.php',
        'member' => '/library_system/member/dashboard.php',
    ];

    return $homes[$role] ?? '/library_system/auth/login.php';
}

function redirectToRoleHome($role)
{
    header("Location: " . roleHomeUrl($role));
    exit();
}

?>
