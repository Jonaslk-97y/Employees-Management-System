<?php
require_once __DIR__ . '/../config/config.php';

if (empty($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: login.php');
    exit;
}
