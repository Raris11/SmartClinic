<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? '/smartclinic/admin/dashboard.php' : '/smartclinic/pasien/dashboard.php'));
} else {
    header('Location: /smartclinic/login.php');
}
exit;