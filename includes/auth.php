<?php
include_once __DIR__ . "/session.php";
include_once __DIR__ . "/roles.php";

function requireRole($roles)
{
    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles, true)) {
        redirectToRoleHome($_SESSION['role'] ?? '');
    }
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isStaffOrAdmin()
{
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'staff'], true);
}
