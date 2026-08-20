<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' . APP_NAME : APP_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<script>
  // Apply saved theme before paint to avoid a flash of the wrong theme.
  (function () {
    var theme = localStorage.getItem('ems-theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
  })();
</script>
