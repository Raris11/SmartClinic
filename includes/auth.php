<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function cekAdmin() {
    cekLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ' . BASE_URL . '/pasien/dashboard.php');
        exit;
    }
}

function cekPasien() {
    cekLogin();
    if ($_SESSION['role'] !== 'pasien') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}