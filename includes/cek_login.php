<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /perpustakaan/auth/login.php');
    exit;
}