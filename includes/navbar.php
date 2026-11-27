<?php
require_once __DIR__ . '/borrowing.php';
sync_overdue_notifications();
$unread = unread_notifications($user);
$activeIcon = $activeIcon ?? 'bi-grid-fill';
$parts = preg_split('/\s+/', trim($user['full_name'])) ?: ['?'];
$initials = strtoupper(mb_substr($parts[0], 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
$avatar = null;
if ($user['role'] === 'student') {      // students see their own profile picture
    $q = db()->prepare('SELECT photo FROM students WHERE user_id = ?'); $q->execute([$user['id']]);
    $ph = (string)$q->fetchColumn();
    if ($ph !== '' && is_file(BASE_PATH . '/uploads/students/' . basename($ph))) $avatar = url('uploads/students/' . basename($ph));
}
?>
<header class="sl-topbar">
  <button class="sl-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu"><i class="bi bi-list"></i></button>
  <div class="sl-title d-lg-none"><i class="bi <?= e($activeIcon) ?>"></i><span><?= e($pageTitle ?? '') ?></span></div>
  <a class="sl-topbar-brand d-none d-lg-flex" href="<?= e(url(role_home($user['role']))) ?>"><img class="sl-logo me-2" src="<?= e(school_logo_url()) ?>" alt=""><?= e(setting('library_name', APP_NAME)) ?></a>
  <a class="sl-bell ms-auto" href="<?= e(url('notifications.php')) ?>" aria-label="Notifications"><i class="bi bi-bell"></i><?php if ($unread > 0): ?><span class="badge rounded-pill bg-danger"><?= $unread > 99 ? '99+' : (int)$unread ?></span><?php endif; ?></a>
  <div class="dropdown">
    <button class="sl-userbtn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
      <?php if ($avatar): ?><img class="sl-avatar" src="<?= e($avatar) ?>" alt=""><?php else: ?><span class="sl-avatar"><?= e($initials) ?></span><?php endif; ?>
      <span class="d-none d-lg-inline ms-2 small"><?= e($user['full_name']) ?></span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
      <li><span class="dropdown-item-text"><strong><?= e($user['full_name']) ?></strong><br><span class="small text-muted"><?= e(ucfirst($user['role'])) ?> · <?= e($user['username']) ?></span></span></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="<?= e(url('notifications.php')) ?>"><i class="bi bi-bell me-2"></i>Notifications</a></li>
      <li><a class="dropdown-item" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-2"></i>Log out</a></li>
    </ul>
  </div>
</header>