<?php
require_once __DIR__ . '/config/config.php';

if (!empty($_SESSION['authenticated'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
