<?php
// admin/includes/auth_guard.php
session_start();
require_once dirname(__DIR__, 1) . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
