<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


define('BASE_URL', '/peminjaman_alat');

// koneksi database
require_once __DIR__ . '/koneksi.php';

