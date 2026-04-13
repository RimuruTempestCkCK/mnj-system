<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

Auth::logout();

// Redirect ke login
header("Location: " . BASE_URL . "/pages/login.php?logout=1");
exit;
