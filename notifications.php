<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/borrowing.php';
require_once __DIR__ . '/includes/pagination.php';
$user = require_login();
[$w, $p] = notif_scope($user);   // students only ever see their own notifications

if (is_post()) {
    csrf_require();
    if (($_POST['action'] ?? '') === 'read_all') {
        db()->prepare("UPDATE notifications n SET n.is_read = 1 WHERE $w AND n.is_read = 0")->execute($p);
        flash('success', 'All notifications marked as read.');
    }
    redirect('notifications.php');
}

/** A usable internal link for a notification (the target page must exist), or null. */
function notif_href(?string $link): ?string
{
    if (!$link) return null;
    $path = ltrim(explode('?', $link)[0], '/');
    return preg_match('#^[A-Za-z0-9_/\-]+\.php$#', $path) && is_file(BASE_PATH . '/' . $path) ? url($link) : null;
}

// Opening a notification marks it as read, then takes the user to the related page (or shows the details).
$detail = null;
if (isset($_GET['open'])) {
    $st = db()->prepare("SELECT n.* FROM notifications n WHERE n.id = ? AND $w");
    $st->execute(array_merge([(int)$_GET['open']], $p));
    $n = $st->fetch();
    if (!$n) { flash('danger', 'Notification not found.'); redirect('notifications.php'); }
    if (!$n['is_read']) db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = ?')->execute([$n['id']]);
    $href = notif_href($n['link']);
    if ($href) { header('Location: ' . $href); exit; }
    $detail = $n;
}

$total = db_count("SELECT COUNT(*) FROM notifications n WHERE $w", $p);
[$page, $pages, $off, $per] = paginate($total, 20);
$st = db()->prepare("SELECT n.* FROM notifications n WHERE $w ORDER BY n.id DESC LIMIT $per OFFSET $off"); $st->execute($p); $rows = $st->fetchAll();
$unread = unread_notifications($user);
$icons = ['borrow' => 'bi-box-arrow-up-right', 'return' => 'bi-box-arrow-in-down-left', 'overdue' => 'bi-exclamation-triangle', 'lost' => 'bi-x-octagon', 'damaged' => 'bi-exclamation-diamond', 'penalty' => 'bi-cash-coin', 'penalty_due' => 'bi-cash-coin'];
$pageTitle = 'Notifications';
include __DIR__ . '/includes/header.php';
?>
<?php if ($detail): ?>
<div class="card p-3 mb-3">
  <div class="d-flex gap-3">
    <div class="stat-icon flex-shrink-0"><i class="bi <?= e($icons[$detail['type']] ?? 'bi-bell') ?>"></i></div>
    <div><h2 class="h6 mb-1"><?= e($detail['title']) ?></h2><p class="mb-1"><?= e($detail['message']) ?></p>
      <div class="small text-muted"><?= e(date('M j, Y g:i A', strtotime($detail['created_at']))) ?></div></div>
  </div>
  <a class="btn btn-light mt-3 align-self-start" href="<?= e(url('notifications.php')) ?>"><i class="bi bi-arrow-left"></i> Back to notifications</a>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3"><span class="text-muted"><?= $unread ?> unread</span>
  <?php if ($unread): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="read_all"><button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-check2-all"></i> Mark all as read</button></form><?php endif; ?></div>
<div class="card p-2">
<?php if (!$rows): ?><div class="empty-state"><i class="bi bi-bell-slash"></i><p class="mt-2 mb-0">You have no notifications.</p></div><?php endif; ?>
<?php foreach ($rows as $n): ?>
  <a class="d-flex gap-3 p-2 border-bottom text-decoration-none text-body <?= $n['is_read'] ? '' : 'bg-primary-subtle rounded' ?>" href="<?= e(url('notifications.php?open=' . (int)$n['id'])) ?>">
    <div class="stat-icon flex-shrink-0" style="width:40px;height:40px"><i class="bi <?= e($icons[$n['type']] ?? 'bi-bell') ?>"></i></div>
    <div class="flex-grow-1 min-w-0">
      <div class="small <?= $n['is_read'] ? 'fw-semibold' : 'fw-bold' ?>"><?= e($n['title']) ?><?php if (!$n['is_read']): ?> <span class="badge rounded-pill text-bg-primary ms-1">New</span><?php endif; ?></div>
      <div class="small"><?= e($n['message']) ?></div><div class="small text-muted"><?= e(date('M j, Y g:i A', strtotime($n['created_at']))) ?></div></div>
    <i class="bi bi-chevron-right text-muted align-self-center"></i>
  </a>
<?php endforeach; ?></div>
<?= pager($page, $pages) ?>
<?php include __DIR__ . '/includes/footer.php';