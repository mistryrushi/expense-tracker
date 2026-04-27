<?php
session_start();
session_destroy();
header('Location: /expense-tracker/auth/login.php');
exit;
