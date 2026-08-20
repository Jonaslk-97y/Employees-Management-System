  <footer class="app-footer">
    <p>&copy; <?= date('Y') ?> Employee Management System — built with PHP, MySQL &amp; XAMPP.</p>
  </footer>

  <script src="assets/js/theme.js"></script>
  <?php if (isset($pageScript)): ?>
  <script src="assets/js/<?= htmlspecialchars($pageScript) ?>"></script>
  <?php endif; ?>
</body>
</html>
