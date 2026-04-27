<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: /expense-tracker/dashboard/');
} else {
    header('Location: /expense-tracker/auth/login.php');
}
exit;
