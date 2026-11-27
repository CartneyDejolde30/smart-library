<?php
// Menu items are listed by role. An item is shown ONLY if its target file exists,
// so navigation never contains dead links while later phases are being added.
$menus = [
  'admin' => [
    ['Dashboard','bi-speedometer2','admin/dashboard.php'],
    ['Books','bi-book','librarian/books/index.php'],
    ['Students','bi-people','librarian/students/index.php'],
    ['Categories','bi-tags','admin/categories/index.php'],
    ['Borrow Book','bi-box-arrow-up-right','librarian/borrow.php'],
    ['Return Book','bi-box-arrow-in-down-left','librarian/return.php'],
    ['Borrowed Books','bi-journal-check','librarian/borrowed.php'],
    ['Scanner','bi-qr-code-scan','librarian/scanner.php'],
    ['Transactions','bi-clock-history','admin/transactions/index.php'],
    ['Overdue','bi-exclamation-triangle','librarian/overdue.php'],
    ['Lost / Damaged','bi-x-octagon','librarian/lost-books.php'],
    ['Penalties','bi-cash-coin','librarian/penalties.php'],
    ['Inventory','bi-boxes','librarian/inventory.php'],
    ['Reports','bi-bar-chart-line','admin/reports/index.php'],
    ['Users','bi-person-gear','admin/users/index.php'],
    ['Activity Logs','bi-journal-text','admin/logs/index.php'],
    ['Settings','bi-gear','admin/settings/index.php'],
    ['Backup & Restore','bi-database','admin/settings/backup.php'],
  ],
  'librarian' => [
    ['Dashboard','bi-speedometer2','librarian/dashboard.php'],
    ['Borrow Book','bi-box-arrow-up-right','librarian/borrow.php'],
    ['Return Book','bi-box-arrow-in-down-left','librarian/return.php'],
    ['Borrowed Books','bi-journal-check','librarian/borrowed.php'],
    ['Scanner','bi-qr-code-scan','librarian/scanner.php'],
    ['Books','bi-book','librarian/books/index.php'],
    ['Students','bi-people','librarian/students/index.php'],
    ['Overdue','bi-exclamation-triangle','librarian/overdue.php'],
    ['Lost / Damaged','bi-x-octagon','librarian/lost-books.php'],
    ['Penalties','bi-cash-coin','librarian/penalties.php'],
    ['Inventory','bi-boxes','librarian/inventory.php'],
    ['Reports','bi-bar-chart-line','librarian/reports/index.php'],
  ],
  'student' => [
    ['Dashboard','bi-speedometer2','student/dashboard.php'],
    ['My Profile','bi-person','student/profile.php'],
    ['My QR Card','bi-qr-code','student/qr-card.php'],
    ['Borrowed Books','bi-book-half','student/borrowed-books.php'],
    ['History','bi-clock-history','student/history.php'],
  ],
];
$items = array_filter($menus[$user['role']] ?? [], fn($m) => is_file(BASE_PATH . '/' . $m[2]));
if (is_file(BASE_PATH . '/notifications.php')) $items[] = ['Notifications', 'bi-bell', 'notifications.php'];
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$isActive = function (string $path) use ($current): bool {
  $u = url($path);
  if ($current === $u) return true;
  if (basename($path) === 'index.php') return str_starts_with($current, dirname($u) . '/');
  return dirname($u) === dirname($current) && str_starts_with(basename($current, '.php'), basename($path, '.php') . '-');   // e.g. inventory-session => Inventory
};
$activeIcon = 'bi-grid-fill';
foreach ($items as [$l, $i, $pth]) { if ($isActive($pth)) { $activeIcon = $i; break; } }
?>
<aside class="offcanvas-lg offcanvas-start sl-sidebar" tabindex="-1" id="sidebar" aria-label="Main navigation">
  <div class="offcanvas-body flex-column p-0">
    <div class="sl-rail-logo d-lg-none"><img src="<?= e(school_logo_url()) ?>" alt="School seal"></div>
    <div class="sl-brand d-none d-lg-flex"><i class="bi bi-qr-code-scan me-2"></i><?= e(APP_NAME) ?></div>
    <nav class="nav flex-column flex-grow-1 px-lg-2 py-lg-2">
      <?php foreach ($items as [$label, $icon, $path]): ?>
        <a class="nav-link sl-link <?= $isActive($path) ? 'active' : '' ?>" href="<?= e(url($path)) ?>"><i class="bi <?= e($icon) ?>"></i><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="sl-logout">
      <a class="nav-link sl-link" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right"></i><span>Log out</span></a>
    </div>
  </div>
</aside>